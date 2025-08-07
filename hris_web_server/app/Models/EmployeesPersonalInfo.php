<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeesPersonalInfo extends Model
{
    use HasFactory;

    protected $table = 'employees_personal_info';

    protected $fillable = [
        'first_name',
        'middle_name',
        'surname',
        'name_extension',
        'date_of_birth',
        'place_of_birth',
        'sex',
        'civil_status',
        'height',
        'weight',
        'blood_type',
        'gsis_id_no',
        'pag_ibig_id_no',
        'philhealth_no',
        'sss_no',
        'tin_no',
        'agency_employee_no',
        'citizenship_country',
        'citizenship',
        'residential_address',
        'residential_address_zip_code',
        'permanent_address',
        'permanent_address_zip_code',
        'telephone_no',
        'mobile_no',
        'email_address',
        'e_signature_id',
        'position',
        'department',
        'leave_credits',
    ];

    public function addEmployeeDetails(array $params = [])
    {
        $validator = validate($params, [
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'surname' => 'required|string|max:255',
            'name_extension' => 'nullable|string|max:255',
            'date_of_birth' => 'required|date',
            'place_of_birth' => 'required|string|max:255',
            'sex' => 'required|in:1,2',
            'civil_status' => 'required|in:1,2,3,4,5',
            'height' => 'required|string|max:255',
            'weight' => 'required|string|max:255',
            'blood_type' => 'required|string|max:255',
            'gsis_id_no' => 'nullable|string|max:255',
            'pag_ibig_id_no' => 'nullable|string|max:255',
            'philhealth_no' => 'nullable|string|max:255',
            'sss_no' => 'nullable|string|max:255',
            'tin_no' => 'nullable|string|max:255',
            'agency_employee_no' => 'nullable|string|max:255',
            'citizenship_country' => 'required|string|max:255',
            'citizenship' => 'required|in:1,2,3,4',
            'residential_address' => 'required|string|max:255',
            'residential_address_zip_code' => 'required|string|max:255',
            'permanent_address' => 'required|string|max:255',
            'permanent_address_zip_code' => 'required|string|max:255',
            'telephone_no' => 'nullable|string|max:255',
            'mobile_no' => 'required|string|max:255',
            'email_address' => 'required|email|max:255',
            'e_signature_id' => 'nullable|exists:media_contents,id',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        $insert_data = [
            'first_name' => $params['first_name'],
            'middle_name' => $params['middle_name'] ?? null,
            'surname' => $params['surname'],
            'name_extension' => $params['name_extension'] ?? null,
            'date_of_birth' => $params['date_of_birth'],
            'place_of_birth' => $params['place_of_birth'],
            'sex' => $params['sex'],
            'civil_status' => $params['civil_status'],
            'height' => $params['height'],
            'weight' => $params['weight'],
            'blood_type' => $params['blood_type'],
            'gsis_id_no' => $params['gsis_id_no'] ?? null,
            'pag_ibig_id_no' => $params['pag_ibig_id_no'] ?? null,
            'philhealth_no' => $params['philhealth_no'] ?? null,
            'sss_no' => $params['sss_no'] ?? null,
            'tin_no' => $params['tin_no'] ?? null,
            'agency_employee_no' => $params['agency_employee_no'] ?? null,
            'citizenship_country' => $params['citizenship_country'],
            'citizenship' => $params['citizenship'],
            'residential_address' => $params['residential_address'],
            'residential_address_zip_code' => $params['residential_address_zip_code'],
            'permanent_address' => $params['permanent_address'],
            'permanent_address_zip_code' => $params['permanent_address_zip_code'],
            'telephone_no' => $params['telephone_no'] ?? null,
            'mobile_no' => $params['mobile_no'],
            'email_address' => $params['email_address'],
            'e_signature_id' => $params['e_signature_id'] ?? null,
            'position' => $params['position'] ?? null,
            'department' => $params['department'] ?? null,
            'leave_credits' => $params['leave_credits'] ?? 0,
        ];

        $insert = $this->create($insert_data);

        return [
            'success' => true,
            'employee_id' => $insert->id,
        ];
    }

    public function getEmployeeDetails($employee_id)
    {
        $validator = validate(['employee_id' => $employee_id], [
            'employee_id' => 'required',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        $query = $this
            ->select(
                'employees_personal_info.id as employee_id',
                'first_name',
                'middle_name',
                'surname',
                'name_extension',
                'date_of_birth',
                'place_of_birth',
                'sex',
                'civil_status',
                'employees_personal_info.height',
                'employees_personal_info.weight',
                'blood_type',
                'gsis_id_no',
                'pag_ibig_id_no',
                'philhealth_no',
                'sss_no',
                'tin_no',
                'agency_employee_no',
                'citizenship_country',
                'citizenship',
                'residential_address',
                'residential_address_zip_code',
                'permanent_address',
                'permanent_address_zip_code',
                'telephone_no',
                'mobile_no',
                'email_address',
                'media_contents.file_name as e_signature_image',
                'position',
                'department',
                'leave_credits',
                'spouse_surname',
                'spouse_name_extension',
                'spouse_first_name',
                'spouse_middle_name',
                'spouse_occupation',
                'spouse_employer_business_name',
                'spouse_business_address',
                'spouse_telephone_no',
                'fathers_surname',
                'fathers_name_extension',
                'fathers_first_name',
                'fathers_middle_name',
                'mothers_surname',
                'mothers_name_extension',
                'mothers_first_name',
                'mothers_middle_name',
            )
            ->leftJoin('employees_family_bg', 'employees_family_bg.employee_id', '=', 'employees_personal_info.id')
            ->leftJoin('media_contents', 'media_contents.id', '=', 'employees_personal_info.e_signature_id')
            ->where('employees_personal_info.id', $employee_id);

        $result = $query->first();

        if (!$result) {
            return [
                'success' => false,
                'message' => 'Employee not found.',
            ];
        }

        return [
            'success' => true,
            'data' => $result->toArray(),
        ];
    }

    public function getEmployeeIdByUserId($user_id)
    {
        $validator = validate(['user_id' => $user_id], [
            'user_id' => 'required|exists:users,id',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        $query = $this
            ->select('employees_personal_info.id as employee_id')
            ->leftJoin('users', 'users.employee_id', '=', 'employees_personal_info.id')
            ->where('users.id', $user_id);

        $result = $query->first();

        if (!$result) {
            return [
                'success' => false,
                'message' => 'Employee not found.',
            ];
        }

        return [
            'success' => true,
            'employee_id' => $result->employee_id,
        ];
    }

    public function employeesLists(array $params = [])
    {
        $q = $params['q'] ?? null;

        $page = $params['page'] ?? 1;
        $offset = ($page - 1) * 10;
        $limit = $params['limit'] ?? DEFAULT_RESULT_LIMIT;

        $query = $this->select(
            'id',
            'mobile_no',
            'position',
            'department',
        )->selectRaw("CONCAT(first_name, ' ', middle_name, ' ', surname, ' ', name_extension) as full_name")
            ->selectRaw("
            CASE
                WHEN (
                    SELECT
                        1
                    FROM
                        users
                    WHERE
                        users.employee_id = employees_personal_info.id
                ) IS NOT NULL THEN 1
                ELSE 0
            END as has_account
        ");

        if ($q) {
            $query->where(function ($subQuery) use ($q) {
                $subQuery->where('first_name', 'LIKE', "%{$q}%")
                    ->orWhere('middle_name', 'LIKE', "%{$q}%")
                    ->orWhere('surname', 'LIKE', "%{$q}%")
                    ->orWhere('name_extension', 'LIKE', "%{$q}%")
                    ->orWhere('mobile_no', 'LIKE', "%{$q}%");
            });
        }

        $result = $query
            ->orderBy('surname', 'asc')
            ->orderBy('first_name', 'asc')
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
            'data' => $result,
            'has_next' => $has_next,
        ];
    }

    public function getEmployeeLeaveCredits($employee_id)
    {

        $query = $this->select('leave_credits')
            ->where('id', $employee_id);

        $result = $query->first();

        if (!$result) {
            return [
                'success' => false,
                'message' => 'Employee not found.',
            ];
        }

        return [
            'success' => true,
            'leave_credits' => $result->leave_credits,
        ];
    }

    public function updateLeaveCredits($employee_id, $new_credits)
    {
        $validator = validate(['employee_id' => $employee_id, 'new_credits' => $new_credits], [
            'employee_id' => 'required|exists:employees_personal_info,id',
            'new_credits' => 'required|numeric|min:0',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        $update = $this->where('id', $employee_id)->update(['leave_credits' => $new_credits]);

        if ($update) {
            return [
                'success' => true,
                'message' => 'Leave credits updated successfully.',
            ];
        }

        return [
            'success' => false,
            'message' => 'Failed to update leave credits.',
        ];
    }

    public function updateEmployeeDetails($employee_id, array $update_set = [])
    {
        if (empty($update_set)) {
            return [
                'success' => false,
                'message' => 'No data to update.',
            ];
        }

        foreach ($update_set as $key => $value) {
            if (!in_array($key, $this->fillable)) {
                unset($update_set[$key]);
            }
        }

        $query = $this->find($employee_id);

        if (!$query->exists()) {
            return [
                'success' => false,
                'message' => 'Update failed. Employee not found.',
            ];
        }

        $update = $query->update($update_set);

        if ($update) {
            return [
                'success' => true,
                'message' => 'Employee details updated successfully.',
            ];
        }
    }

    public function getESignatureImageAttribute($value)
    {
        return $value ? asset(E_SIGNATURE_IMAGE_UPLOAD_RELATIVE_PATH . $value) : null;
    }
}
