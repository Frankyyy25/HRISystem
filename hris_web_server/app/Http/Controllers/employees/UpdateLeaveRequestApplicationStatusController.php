<?php

namespace App\Http\Controllers\employees;

use App\Http\Controllers\Controller;
use App\Models\EmployeesLeaveRequest;
use App\Models\EmployeesPersonalInfo;
use App\Models\Notifications;
use App\Models\Users;

use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

use App\Http\Requests\employees\UpdateLeaveRequestStatusRequest;
use App\Http\Resources\employees\UpdateLeaveRequestResource;

use App\Enums\ConstantsEnums;
use App\Enums\EndpointGroups;

class UpdateLeaveRequestApplicationStatusController extends Controller
{
    /**
     * Handle the incoming request.
     */
    protected $approveTypes = [
        EMP_LEAVE_STATUS_APPROVED,
        EMP_LEAVE_STATUS_DECLINED,
    ];

    /**
     * @apiResource App\Http\Resources\employees\UpdateLeaveRequestResource
     */
    #[Group(EndpointGroups::EMP_LEAVE_REQUESTS->value)]
    #[Endpoint('Update leave request status', 'this endpoint allows the HR, Department Head, or City Admin/MAYOR to approve or decline a leave request.', true)]
    public function __invoke(UpdateLeaveRequestStatusRequest $request): UpdateLeaveRequestResource
    {
        try {
            $this->start_transact();

            $post = $request->validated(); // Only validated data

            $leave_request_id = $post['leave_request_id'];
            $approve_type = $post['approve_type'] == 1 ? EMP_LEAVE_STATUS_APPROVED : EMP_LEAVE_STATUS_DECLINED;
            $account_type = $post['account_type'];
            $user_id = $post['user_id'];

            $EmployeesLeaveRequest = new EmployeesLeaveRequest;

            $leaveStatusResult = $EmployeesLeaveRequest->checkLeaveRequestStatus([
                'leave_request_id' => $leave_request_id
            ]);
            if (!$leaveStatusResult['success']) {
                throw new \Exception($leaveStatusResult['message']);
            }
            $leaveStatusResultData = $leaveStatusResult['data'];

            $current_application_status = $leaveStatusResultData['application_status'];
            $employee_id = $leaveStatusResultData['employee_id'];
            $from_date = $leaveStatusResultData['from_date'];
            $to_date = $leaveStatusResultData['to_date'];

            $usersResult = (new Users)->getUserIdByEmployeeId($employee_id);
            if (!$usersResult['success']) {
                throw new \Exception($usersResult['message']);
            }
            $target_employee_user_id = $usersResult['user_id'];

            $Notifications = new Notifications;

            $validateStatus = $this->validateApplicationStatus($current_application_status, $account_type);
            if (!$validateStatus['success']) {
                throw new \Exception($validateStatus['message']);
            }

            if (in_array($current_application_status, $this->approveTypes)) {
                throw new \Exception('This leave request has already been processed.');
            }

            $setParams = $this->validateAccountType($account_type, $user_id);
            if ($approve_type === EMP_LEAVE_STATUS_APPROVED) {
                unset($setParams['decline_type']);

                // - check leave credits
                if ($account_type === ACCOUNT_TYPE_HEAD_ADMIN) {
                    $EmployeesPersonalInfo = new EmployeesPersonalInfo;
                    $leaveCredits = $EmployeesPersonalInfo->getEmployeeLeaveCredits($employee_id);
                    if (!$leaveCredits['success']) {
                        write_log('ERROR: leave credits not found for employee ID: ' . $employee_id, 'error');
                        throw new \Exception('something went wrong. please try again later.');
                    }

                    $leave_credits = $leaveCredits['leave_credits'];
                    $days_between = getDaysBetween($from_date, $to_date);

                    if ($leave_credits >= $days_between) {
                        $setParams['with_pay_flg'] = ConstantsEnums::LEAVE_WITH_PAY_FLG->asInt();
                    }

                    if ($leave_credits > 0) {
                        $remaining_credits = $leave_credits - $days_between;
                        $updateCreditsResult = $EmployeesPersonalInfo->updateLeaveCredits($employee_id, $remaining_credits);
                        if (!$updateCreditsResult['success']) {
                            write_log('ERROR: failed to update leave credits for employee ID: ' . $employee_id, 'error');
                            throw new \Exception('something went wrong. please try again later.');
                        }
                    }

                    // - notify the employee about the approved leave request
                    $empNotifParams = array_merge(
                        getNotifParams(NOTIF_TYPE_LEAVE_REQUEST_APPLICATION_APPROVED, [
                            'from_date' => $from_date,
                            'to_date' => $to_date,
                        ]),
                        [
                            'source_user_id' => $user_id,
                            'target_user_id' => $target_employee_user_id,
                        ]
                    );
                    $notifResult = $Notifications->createNotification($empNotifParams);
                    if (!$notifResult['success']) {
                        write_log(__METHOD__ . ' Failed to create notification: ' . $notifResult['message'], 'error');
                    }

                    // - notify HR about the approved leave request
                    $hrNotifParams = array_merge(
                        getNotifParams(NOTIF_TYPE_LEAVE_REQUEST_APPLICATION_APPROVED_HR, [
                            'employee_id' => $employee_id,
                        ]),
                        [
                            'source_user_id' => $user_id,
                        ]
                    );
                    $notifResult = $Notifications->createNotification($hrNotifParams);
                    if (!$notifResult['success']) {
                        write_log(__METHOD__ . ' Failed to create notification: ' . $notifResult['message'], 'error');
                    }
                }

                // - notify the appropriate approver about the approved leave request in the process
                $notifParams = getNotifParams(NOTIF_TYPE_LEAVE_REQUEST_APRROVED_PROCESS, [
                    'account_type' => $account_type,
                ]);
                $notifParams['source_user_id'] = $user_id;

                if (!empty($notifParams)) {
                    $notifResult = $Notifications->createNotification($notifParams);
                    if (!$notifResult['success']) {
                        write_log(__METHOD__ . ' Failed to create notification: here' . $notifResult['message'], 'error');
                    }
                }
            } else {
                $setParams['application_status'] = EMP_LEAVE_STATUS_DECLINED;

                // - notify employee about the declined leave request
                $hrNotifParams = array_merge(
                    getNotifParams(NOTIF_TYPE_LEAVE_REQUEST_APPLICATION_DECLINED, [
                        'employee_id' => $employee_id,
                        'from_date' => $from_date,
                        'to_date' => $to_date,
                    ]),
                    [
                        'source_user_id' => $user_id,
                        'target_user_id' => $target_employee_user_id,
                    ]
                );
                $notifResult = $Notifications->createNotification($hrNotifParams);
                if (!$notifResult['success']) {
                    write_log(__METHOD__ . ' Failed to create notification: ' . $notifResult['message'], 'error');
                }
            }

            $params = array_merge($setParams, [
                'leave_request_id' => $leave_request_id,
                'decline_reason' => $post['decline_reason'] ?? null,
                'account_type' => $account_type,
            ]);
            if ($approve_type === EMP_LEAVE_STATUS_APPROVED) {
                unset($params['decline_reason']);
            }

            $result = $EmployeesLeaveRequest->updateLeaveStatus($params);
            if (!$result['success']) {
                throw new \Exception($result['message']);
            }

            $this->commit_transact();

            $res = [
                'status' => true,
                'message' => 'Leave request status updated successfully.',
            ];
        } catch (\Exception $e) {
            $this->rollback_transact();
            $res = [
                'status' => false,
                'message' => $e->getMessage(),
            ];
        } finally {
            $this->end_transact();
        }

        return new UpdateLeaveRequestResource($res);
    }


    private function validateAccountType($accountType, $userId)
    {
        switch ($accountType) {
            case ACCOUNT_TYPE_ADMIN:
                return [
                    'application_status' => EMP_LEAVE_STATUS_PENDING_DEPT_HEAD,
                    'decline_type' => EMP_LEAVE_DECLINE_TYPE_HR,
                    'hr_approver_id' => $userId,
                ];
            case ACCOUNT_TYPE_DEPT_HEAD:
                return [
                    'application_status' => EMP_LEAVE_STATUS_PENDING_CITY_ADMIN_MAYOR,
                    'decline_type' => EMP_LEAVE_DECLINE_TYPE_DEPT_HEAD,
                    'dept_head_approver_id' => $userId,
                ];
            case ACCOUNT_TYPE_HEAD_ADMIN:
                return [
                    'application_status' => EMP_LEAVE_STATUS_APPROVED,
                    'decline_type' => EMP_LEAVE_DECLINE_TYPE_CITY_ADMIN_MAYOR,
                    'city_admin_approver_id' => $userId,
                ];

            default:
                return [];
        }
    }

    private function validateApplicationStatus($applicationStatus, $accountType)
    {
        if ($applicationStatus === EMP_LEAVE_STATUS_PENDING_HR && $accountType !== ACCOUNT_TYPE_ADMIN) {
            return [
                'message' => 'Invalid access. Only HR can approve or decline this leave request.',
                'success' => false,
            ];
        }

        if ($applicationStatus === EMP_LEAVE_STATUS_PENDING_DEPT_HEAD && $accountType !== ACCOUNT_TYPE_DEPT_HEAD) {
            return [
                'message' => 'Invalid access. Only Department Head can approve or decline this leave request.',
                'success' => false,
            ];
        }

        if ($applicationStatus === EMP_LEAVE_STATUS_PENDING_CITY_ADMIN_MAYOR && $accountType !== ACCOUNT_TYPE_HEAD_ADMIN) {
            return [
                'message' => 'Invalid access. Only City Admin or Mayor can approve or decline this leave request.',
                'success' => false,
            ];
        }

        return [
            'success' => true,
        ];
    }
}
