<?php

namespace App\Http\Controllers\employees;

use App\Http\Controllers\Controller;
use App\Models\EmployeesLeaveRequest;

use App\Http\Requests\employees\CancelLeaveRequestRequest;
use App\Http\Resources\CommonResource;

use App\Enums\EndpointGroups;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

class CancelLeaveRequestController extends Controller
{
    /**
     * @apiResource App\Http\Resources\CommonResource
     */
    #[Group(EndpointGroups::EMP_LEAVE_REQUESTS->value)]
    #[Endpoint('Cancel Leave Request', 'This endpoint allows the employee to cancel their leave request.', true)]
    public function __invoke(CancelLeaveRequestRequest $request)
    {
        //
        try {
            $this->start_transact();

            $post = $request->validated();

            $EmployeesLeaveRequest = new EmployeesLeaveRequest;

            // - verify ownership of the leave request
            $checkOwnership = $EmployeesLeaveRequest->checkLeaveRequestStatus($post);
            if (!$checkOwnership['success']) {
                throw new \Exception($checkOwnership['message']);
            }

            $data = $checkOwnership['data'];
            if ($data['employee_id'] !== $post['employee_id']) {
                throw new \Exception('You are not authorized to cancel this leave request.');
            }

            $post['application_status'] = EMP_LEAVE_STATUS_CANCELLED;
            $result = $EmployeesLeaveRequest->updateLeaveStatus($post);
            if (!$result['success']) {
                throw new \Exception($result['message']);
            }

            $this->commit_transact();

            $res = [
                'message' => 'Your leave request has been successfully cancelled.',
                'status' => true,
            ];
        } catch (\Exception $e) {
            $this->rollback_transact();

            $res = [
                'message' => $e->getMessage(),
                'status' => false,
            ];
        } finally {
            $this->end_transact();
        }

        return new CommonResource($res);
    }
}
