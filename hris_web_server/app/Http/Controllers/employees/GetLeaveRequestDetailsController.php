<?php

namespace App\Http\Controllers\employees;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmployeesLeaveRequest;

use App\Http\Requests\employees\GetLeaveRequestDetailsRequest;
use App\Http\Resources\employees\GetLeaveRequestDetailsResource;

use App\Enums\EndpointGroups;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

class GetLeaveRequestDetailsController extends Controller
{
    /**
     * @apiResource App\Http\Resources\employees\GetLeaveRequestDetailsResource
     */
    #[Group(EndpointGroups::EMP_LEAVE_REQUESTS->value)]
    #[Endpoint('Get Leave Request Details', 'This endpoint is to retrieve the details of the leave request', true)]
    public function __invoke(GetLeaveRequestDetailsRequest $request): GetLeaveRequestDetailsResource
    {
        //
        try {
            $post = $request->validated();

            $leaveRequestId = $post['leave_request_id'] ?? null;

            $result = (new EmployeesLeaveRequest())->getLeaveRequestDetails($leaveRequestId);
            if (!$result['success']) {
                throw new \Exception($result['message']);
            }

            $is_owner = false;
            $data = $result['data'];

            if ($post['employee_id'] == $data['employee_id']) {
                $is_owner = true;
            }

            $res = [
                'data' => $data,
                'status' => true,
                'is_owner_flg' => $is_owner,
            ];
        } catch (\Exception $e) {
            $res = [
                'message' => $e->getMessage(),
                'status' => false,
            ];
        }

        return new GetLeaveRequestDetailsResource($res);
    }
}
