<?php

namespace App\Http\Controllers\employees;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmployeesLeaveRequest;
use App\Models\Notifications;
use App\Http\Requests\employees\ApplicationForLeaveRequest;
use App\Http\Resources\employees\ApplicationForLeaveResource;
use App\Enums\EndpointGroups;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

class ApplicationForLeaveController extends Controller
{
    /**
     * @apiResource App\Http\Resources\employees\ApplicationForLeaveResource
     */
    #[Group(EndpointGroups::EMP_LEAVE_REQUESTS->value)]
    #[Endpoint('Application for leave.', 'This endpoint allows employees to apply for a leave request.', true)]
    public function __invoke(ApplicationForLeaveRequest $request): ApplicationForLeaveResource
    {
        //
        try {
            $this->start_transact();

            $post = $request->validated();
            $post['application_status'] = EMP_LEAVE_STATUS_PENDING_HR;

            if ($request->hasFile('file_attachment')) {
                $uploadESignature = file_upload([
                    'uploaded_file' => $request->file('file_attachment'),
                    'file_prefix' => 'leave_file_attachment',
                    'upload_path' => LEAVE_APPLICATION_ATTACHMENT_UPLOAD_PATH,
                ]);

                if (!$uploadESignature['success']) {
                    throw new \Exception('Failed to upload file attachment');
                }

                $post['file_attachment_id'] = $uploadESignature['content_id'];
            }

            $EmployeesLeaveRequest = new EmployeesLeaveRequest();
            $result = $EmployeesLeaveRequest->addNewLeaveRequest($post);
            if (!$result['success']) {
                throw new \Exception($result['message']);
            }

            // - create notification for HR
            $notif_params = [
                'title' => 'New Leave Request',
                'body' => 'A new leave request has been submitted by employee ID: ' . $post['employee_id'],
                'source_user_id' => $post['user_id'],
                'type' => NOTIF_TYPE_LEAVE_REQUEST_APPLICATION,
            ];
            $notifResult = (new Notifications)->createNotification($notif_params);
            if (!$notifResult['success']) {
                write_log(__METHOD__ . ' Failed to create notification: ' . $notifResult['message'], 'error');
            }

            $this->commit_transact();
            $res = [
                'message' => 'Leave request successfully submitted.',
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

        return new ApplicationForLeaveResource($res);
    }
}
