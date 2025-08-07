<?php

namespace App\Http\Controllers\employees;

use App\Http\Controllers\Controller;
use App\Models\EmployeesLeaveRequest;

use App\Http\Resources\employees\GetEmployeesLeaveRequestsListResource;
use App\Http\Requests\employees\GetMyLeavesRequest;

use App\Enums\EndpointGroups;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

class GetMyLeavesController extends Controller
{
    /**
     * @apiResource App\Http\Resources\employees\GetEmployeesLeaveRequestsListResource
     */
    #[Group(EndpointGroups::EMP_LEAVE_REQUESTS->value)]
    #[Endpoint('Get My Leave Requests', 'This endpoint is to retrieve lists of the leave requests of the employee. only them can access this api.', true)]

    public function __invoke(GetMyLeavesRequest $request)
    {
        //
        try {
            $post = $request->validated();
            $post['target_employee_id'] = $post['employee_id'];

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
