<?php

namespace App\Http\Controllers\employees;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmployeesLeaveRequest;
use App\Http\Requests\employees\GetEmployeesLeaveRequestsListRequest;
use App\Http\Resources\employees\GetEmployeesLeaveRequestsListResource;
use App\Enums\EndpointGroups;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

class GetEmployeesLeaveRequestsListController extends Controller
{
    /**
     * @apiResource App\Http\Resources\employees\GetEmployeesLeaveRequestsListResource
     */
    #[Group(EndpointGroups::EMP_LEAVE_REQUESTS->value)]
    #[Endpoint('Get Leave Requests Lists', 'This endpoint is to retrieve lists of leave requests of specific employee or all employees. Only HR can access this endpoint', true)]
    public function __invoke(GetEmployeesLeaveRequestsListRequest $request)
    {
        //
        try {
            $post = $request->validated();

            $target_employee_id = $post['target_employee_id'] ?? null;
            $current_employee_id = $post['employee_id'] ?? null;
            $adminAccountType = [ACCOUNT_TYPE_ADMIN, ACCOUNT_TYPE_HEAD_ADMIN];

            // - to ensure that the non-admin account cant access
            // - the leave requests of other employees
            if (!in_array($post['account_type'], $adminAccountType) && is_null($target_employee_id)) {
                write_log('Unauthorized access attempt by user ID: ' . $post['user_id'] . ' without employee ID.');
                throw new \Exception('Invalid access.');
            }

            // - check if the requested employee ID is the same
            // - as the requestor's employee ID
            // - when the requestor is not an admin account type
            if (!is_null($target_employee_id)) {
                if (!in_array($post['account_type'], $adminAccountType) && $current_employee_id != $target_employee_id) {
                    write_log('Unauthorized access attempt by user ID: ' . $post['user_id'] . ' for employee ID: ' . $target_employee_id);
                    throw new \Exception('Invalid access.');
                }
            }

            $result = (new EmployeesLeaveRequest)->getLeaveRequestLists($post);

            $res = [
                'data' => $result['data'],
                'has_next' => $result['has_next'],
                'status' => true,
            ];
        } catch (\Exception $e) {
            $res = [
                'message' => $e->getMessage(),
                'status' => false,
            ];
        }

        return new GetEmployeesLeaveRequestsListResource($res);
    }
}
