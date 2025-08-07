<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\ConstantsEnums;

class EmployeesLeaveRequest extends Model
{
    use HasFactory;

    protected $table = 'employees_leave_requests';

    protected $fillable = [
        'employee_id',
        'hr_approver_id',
        'dept_head_approver_id',
        'city_admin_approver_id',
        'commutation',
        'leave_type',
        'leave_details_type',
        'leave_details_specify',
        'from_date',
        'to_date',
        'application_status',
        'with_pay_flg',
        'decline_type',
        'decline_reason',
        'file_attachment_id',
    ];

    protected $applicationStatus = [
        EMP_LEAVE_STATUS_CANCELLED,
        EMP_LEAVE_STATUS_PENDING_HR,
        EMP_LEAVE_STATUS_PENDING_DEPT_HEAD,
        EMP_LEAVE_STATUS_PENDING_CITY_ADMIN_MAYOR,
        EMP_LEAVE_STATUS_APPROVED,
        EMP_LEAVE_STATUS_DECLINED,
    ];

    protected $declineTypes = [
        EMP_LEAVE_DECLINE_TYPE_HR,
        EMP_LEAVE_DECLINE_TYPE_DEPT_HEAD,
        EMP_LEAVE_DECLINE_TYPE_CITY_ADMIN_MAYOR,
    ];

    protected $allowedToUpdateStatus = [
        ACCOUNT_TYPE_ADMIN,
        ACCOUNT_TYPE_DEPT_HEAD,
        ACCOUNT_TYPE_HEAD_ADMIN,
    ];

    protected $withPayFlgs = [];

    public function __construct()
    {
        $this->withPayFlgs = [
            ConstantsEnums::LEAVE_WITH_PAY_FLG->asInt(),
            ConstantsEnums::LEAVE_WITHOUT_PAY_FLG->asInt(),
        ];
    }

    public function addNewLeaveRequest(array $params = [])
    {
        $validator = validate($params, [
            'employee_id' => 'required|exists:employees_personal_info,id',
            'commutation' => 'required|in:1,2',
            'leave_type' => 'required|integer|between:1,14',
            'leave_details_type' => 'nullable|integer|between:1,8',
            'leave_details_specify' => 'nullable|string|max:255',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'application_status' => 'required|in:1,2,3',
            'file_attachment_id' => 'nullable|exists:media_contents,id',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        $insert_data = [
            'employee_id' => $params['employee_id'],
            'commutation' => $params['commutation'],
            'leave_type' => $params['leave_type'],
            'leave_details_type' => $params['leave_details_type'] ?? null,
            'leave_details_specify' => $params['leave_details_specify'] ?? null,
            'from_date' => $params['from_date'],
            'to_date' => $params['to_date'],
            'application_status' => $params['application_status'],
            'file_attachment_id' => $params['file_attachment_id'] ?? null,
        ];

        $insert = $this->create($insert_data);

        return [
            'success' => true,
            'leave_request_id' => $insert->id,
        ];
    }

    public function getLeaveRequestLists(array $params = [])
    {
        $q = $params['q'] ?? null;
        $target_employee_id = $params['target_employee_id'] ?? null;
        $application_status = $params['application_status'] ?? null;

        $page = $params['page'] ?? 1;
        $offset = ($page - 1) * 10;
        $limit = $params['limit'] ?? DEFAULT_RESULT_LIMIT;

        $query = $this
            ->select(
                'employees_leave_requests.id as leave_request_id',
                'employees_leave_requests.employee_id',
                'commutation',
                'leave_type',
                'leave_details_type',
                'leave_details_specify',
                'from_date',
                'to_date',
                'application_status',
                'with_pay_flg',
                'decline_type',
                'decline_reason',
                'media_contents.file_name as file_attachment',
                'employees_leave_requests.created_at as date_filed'
            )->selectRaw('CONCAT(employees_personal_info.first_name, " ", employees_personal_info.middle_name, " ", employees_personal_info.surname, " ", employees_personal_info.name_extension) as employee_fullname')
            ->selectRaw('DATEDIFF(to_date, from_date) as total_days')
            ->leftJoin('media_contents', "media_contents.id", "=", "employees_leave_requests.file_attachment_id")
            ->join('employees_personal_info', 'employees_personal_info.id', '=', 'employees_leave_requests.employee_id');

        if ($q) {
            $query->where(function ($subQuery) use ($q) {
                $subQuery->where('employees_personal_info.first_name', 'LIKE', "%{$q}%")
                    ->orWhere('employees_personal_info.middle_name', 'LIKE', "%{$q}%")
                    ->orWhere('employees_personal_info.surname', 'LIKE', "%{$q}%")
                    ->orWhere('employees_personal_info.name_extension', 'LIKE', "%{$q}%");
            });
        }

        if ($target_employee_id) {
            $query->where('employees_leave_requests.employee_id', $target_employee_id);
        }

        if (!is_null($application_status)) {
            $query->where('employees_leave_requests.application_status', $application_status);
        }

        $result = $query
            ->orderByDesc('employees_leave_requests.created_at')
            ->offset($offset)
            ->limit($limit + 1)
            ->get();

        $has_next = false;

        if ($result->count() > $limit) {
            $has_next = true;
            $result->pop();
        }

        return [
            'success' => true,
            'data' => $result->toArray(),
            'has_next' => $has_next,
        ];
    }

    public function updateLeaveStatus(array $params = [])
    {
        $validator = validate($params, [
            'leave_request_id' => 'required|exists:employees_leave_requests,id',
            'account_type' => 'nullable|in:' . implode(',', $this->allowedToUpdateStatus),
            'application_status' => 'nullable|in:' . implode(',', $this->applicationStatus),
            'awith_pay_flg' => 'nullable|in:' . implode(',', $this->withPayFlgs),
            'decline_type' => 'nullable|in:' . implode(',', $this->declineTypes),
            'decline_reason' => 'nullable|string|max:255',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        $update_data = [
            'application_status' => $params['application_status'],
            'decline_type' => $params['decline_type'] ?? null,
            'decline_reason' => $params['decline_reason'] ?? null,
        ];

        if (isset($params['hr_approver_id'])) {
            $update_data['hr_approver_id'] = $params['hr_approver_id'];
        }
        if (isset($params['dept_head_approver_id'])) {
            $update_data['dept_head_approver_id'] = $params['dept_head_approver_id'];
        }
        if (isset($params['city_admin_approver_id'])) {
            $update_data['city_admin_approver_id'] = $params['city_admin_approver_id'];
        }
        if (isset($params['with_pay_flg'])) {
            $update_data['with_pay_flg'] = $params['with_pay_flg'];
        }

        $this->where('id', $params['leave_request_id'])->update($update_data);

        return [
            'success' => true,
            'message' => 'Leave request status updated successfully.',
        ];
    }

    public function checkLeaveRequestStatus(array $params = [])
    {
        $validator = validate($params, [
            'leave_request_id' => 'required',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        $result = $this->select(
            'employee_id',
            'application_status',
            'from_date',
            'to_date',
        )->find($params['leave_request_id']);

        if (!$result) {
            return [
                'success' => false,
                'message' => 'Leave request not found.',
            ];
        }

        return [
            'success' => true,
            'data' => $result->toArray(),
        ];
    }

    public function getLeaveRequestDetails($leave_request_id)
    {
        $result = $this
            ->select(
                'employees_leave_requests.id as leave_request_id',
                'employees_leave_requests.employee_id',
                'commutation',
                'leave_type',
                'leave_details_type',
                'leave_details_specify',
                'from_date',
                'to_date',
                'application_status',
                'with_pay_flg',
                'decline_type',
                'decline_reason',
                'media_contents.file_name as file_attachment',
                'employees_leave_requests.created_at as date_filed'
            )
            ->selectRaw('CONCAT(employees_personal_info.first_name, " ", employees_personal_info.middle_name, " ", employees_personal_info.surname, " ", employees_personal_info.name_extension) as employee_fullname')
            ->selectRaw('DATEDIFF(to_date, from_date) as total_days')
            ->leftJoin('media_contents', 'media_contents.id', '=', 'employees_leave_requests.file_attachment_id')
            ->join('employees_personal_info', 'employees_personal_info.id', '=', 'employees_leave_requests.employee_id')
            ->where('employees_leave_requests.id', $leave_request_id)
            ->first();

        if (!$result) {
            return [
                'success' => false,
                'message' => 'Leave request not found.',
            ];
        }

        return [
            'success' => true,
            'data' => $result->toArray(),
        ];
    }

    public function getLeaveSummaryReport(array $params = [])
    {
        $employee_id = $params['target_employee_id'] ?? null;

        $q = $params['q'] ?? null;
        $page = $params['page'] ?? 1;
        $offset = ($page - 1) * 10;
        $limit = $params['limit'] ?? DEFAULT_RESULT_LIMIT;

        $query = $this
            ->select(
                'employees_personal_info.id as employee_id',
                'employees_personal_info.leave_credits'
            )
            ->selectRaw('
                CONCAT(employees_personal_info.first_name, " ", employees_personal_info.surname, " ", employees_personal_info.name_extension) AS full_name,
                SUM(CASE WHEN employees_leave_requests.leave_type = ' . EMP_LEAVE_TYPE_VACATION_LEAVE . ' AND employees_leave_requests.application_status = ' . EMP_LEAVE_STATUS_APPROVED . ' THEN 1 ELSE 0 END) AS total_vl_leaves,
                SUM(CASE WHEN employees_leave_requests.leave_type = ' . EMP_LEAVE_TYPE_MANDATORY_FORCED_LEAVE . ' AND employees_leave_requests.application_status = ' . EMP_LEAVE_STATUS_APPROVED . ' THEN 1 ELSE 0 END) AS total_mfl_leaves,
                SUM(CASE WHEN employees_leave_requests.leave_type = ' . EMP_LEAVE_TYPE_SICK_LEAVE . ' AND employees_leave_requests.application_status = ' . EMP_LEAVE_STATUS_APPROVED . ' THEN 1 ELSE 0 END) AS total_sl_leaves,
                SUM(CASE WHEN employees_leave_requests.leave_type = ' . EMP_LEAVE_TYPE_MATERNITY_LEAVE . ' AND employees_leave_requests.application_status = ' . EMP_LEAVE_STATUS_APPROVED . ' THEN 1 ELSE 0 END) AS total_ml_leaves,
                SUM(CASE WHEN employees_leave_requests.leave_type = ' . EMP_LEAVE_TYPE_PATERNITY_LEAVE . ' AND employees_leave_requests.application_status = ' . EMP_LEAVE_STATUS_APPROVED . ' THEN 1 ELSE 0 END) AS total_pl_leaves,
                SUM(CASE WHEN employees_leave_requests.leave_type = ' . EMP_LEAVE_TYPE_SPECIAL_PRIVILEGE_LEAVE . ' AND employees_leave_requests.application_status = ' . EMP_LEAVE_STATUS_APPROVED . ' THEN 1 ELSE 0 END) AS total_spl_leaves,
                SUM(CASE WHEN employees_leave_requests.leave_type = ' . EMP_LEAVE_TYPE_SOLO_PARENT_LEAVE . ' AND employees_leave_requests.application_status = ' . EMP_LEAVE_STATUS_APPROVED . ' THEN 1 ELSE 0 END) AS total_solo_leaves,
                SUM(CASE WHEN employees_leave_requests.leave_type = ' . EMP_LEAVE_TYPE_STUDY_LEAVE . ' AND employees_leave_requests.application_status = ' . EMP_LEAVE_STATUS_APPROVED . ' THEN 1 ELSE 0 END) AS total_study_leaves,
                SUM(CASE WHEN employees_leave_requests.leave_type = ' . EMP_LEAVE_TYPE_10_DAY_VAWC_LEAVE . ' AND employees_leave_requests.application_status = ' . EMP_LEAVE_STATUS_APPROVED . ' THEN 1 ELSE 0 END) AS total_vawc_leaves,
                SUM(CASE WHEN employees_leave_requests.leave_type = ' . EMP_LEAVE_TYPE_REHABILITATION_PRIVILEGE . ' AND employees_leave_requests.application_status = ' . EMP_LEAVE_STATUS_APPROVED . ' THEN 1 ELSE 0 END) AS total_rehab_leaves,
                SUM(CASE WHEN employees_leave_requests.leave_type = ' . EMP_LEAVE_TYPE_SPECIAL_LEAVE_BENEFITS_FOR_WOMEN . ' AND employees_leave_requests.application_status = ' . EMP_LEAVE_STATUS_APPROVED . ' THEN 1 ELSE 0 END) AS total_slbw_leaves,
                SUM(CASE WHEN employees_leave_requests.leave_type = ' . EMP_LEAVE_TYPE_SPECIAL_EMERGENCY_CALAMITY_LEAVE . ' AND employees_leave_requests.application_status = ' . EMP_LEAVE_STATUS_APPROVED . ' THEN 1 ELSE 0 END) AS total_emergency_leaves,
                SUM(CASE WHEN employees_leave_requests.leave_type = ' . EMP_LEAVE_TYPE_ADOPTION_LEAVE . ' AND employees_leave_requests.application_status = ' . EMP_LEAVE_STATUS_APPROVED . ' THEN 1 ELSE 0 END) AS total_adoption_leaves,
                SUM(CASE WHEN employees_leave_requests.leave_type = ' . EMP_LEAVE_TYPE_OTHERS . ' AND employees_leave_requests.application_status = ' . EMP_LEAVE_STATUS_APPROVED . ' THEN 1 ELSE 0 END) AS total_other_leaves
            ')
            ->join('employees_personal_info', 'employees_personal_info.id', '=', 'employees_leave_requests.employee_id')
            ->whereYear('employees_leave_requests.created_at', now()->year)
            ->groupBy(
                         'employees_personal_info.id',
                         'employees_personal_info.leave_credits',
                         'employees_personal_info.first_name',
                         'employees_personal_info.surname',
                         'employees_personal_info.name_extension'
                    );

        if (!is_null($employee_id)) {
            $query->where('employees_personal_info.id', $employee_id);
        }

        if (!is_null($q)) {
            $query->where(function ($subQuery) use ($q) {
                $subQuery->where('employees_personal_info.first_name', 'LIKE', "%{$q}%")
                    ->orWhere('employees_personal_info.surname', 'LIKE', "%{$q}%")
                    ->orWhere('employees_personal_info.name_extension', 'LIKE', "%{$q}%");
            });
        }

        $result = $query
            ->orderByDesc('employees_personal_info.leave_credits')
            ->offset($offset)
            ->limit($limit + 1)
            ->get();

        $has_next = false;

        if ($result->count() > $limit) {
            $has_next = true;
            $result->pop();
        }

        return [
            'success' => true,
            'data' => $result ? $result->toArray() : [],
            'has_next' => $has_next,
        ];
    }


    public function getFileAttachmentAttribute($value)
    {
        return $value ? asset(LEAVE_APPLICATION_ATTACHMENT_UPLOAD_RELATIVE_PATH . $value) : null;
    }
}
