<?php

namespace App\Http\Controllers\employees;

use App\Http\Controllers\Controller;
use App\Http\Requests\employees\DeleteOtherFilesRequest;
use App\Http\Resources\employees\DeleteOtherFilesResource;

use App\Models\EmployeesOtherFiles;
use App\Models\MediaContents;

use App\Enums\EndpointGroups;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

class DeleteOtherFilesController extends Controller
{
    /**
     * @apiResource App\Http\Resources\employees\DeleteOtherFilesResource
     */
    #[Group(EndpointGroups::EMPLOYEES->value)]
    #[Endpoint('Delete Employee Other Files', 'This endpoint allows to delete other files of the employee. If the requestor is non-admin, make sure that they are the owner of the target file', true)]
    public function __invoke(DeleteOtherFilesRequest $request)
    {
        //
        try {
            $post = $request->validated();

            if (!in_array($post['account_type'], $this->superAccounts)) {
                $target_employee_id = $post['employee_id'];
            }

            $target_file_id = $post['target_file_id'];

            $EmployeesOtherFiles = new EmployeesOtherFiles();

            // - get file details
            $fileDetails = $EmployeesOtherFiles->getFileDetails(['file_id' => $target_file_id]);
            if (!$fileDetails['success']) {
                throw new \Exception($fileDetails['message']);
            }
            $fileDetailsData = $fileDetails['data'];

            $owner_employee_id = $fileDetailsData['employee_id'];
            $media_id = $fileDetailsData['media_id'];
            $media_file_name = $fileDetailsData['media_file_name'];

            if (isset($target_employee_id) && $target_employee_id != $owner_employee_id) {
                throw new \Exception('You are not allowed to delete this file.');
            }

            $deleteOtherFile = $EmployeesOtherFiles->deleteOtherFile($target_file_id);
            if (!$deleteOtherFile['success']) {
                throw new \Exception($deleteOtherFile['message']);
            }

            $hardDeleteMedia = (new MediaContents())->hardDeleteMedia($media_id);
            if (!$hardDeleteMedia['success']) {
                throw new \Exception($hardDeleteMedia['message']);
            }

            $file_path = EMPLOYEE_OTHER_FILES_UPLOAD_PATH . "/" . $media_file_name;
            write_log("Deleting file: {$file_path}");
            $result = unlink_file($file_path);
            if (!$result['success']) {
                throw new \Exception($result['message']);
            }

            $this->commit_transact();
            $res = [
                'message' => 'File deleted successfully.',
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

        return new DeleteOtherFilesResource($res);
    }
}
