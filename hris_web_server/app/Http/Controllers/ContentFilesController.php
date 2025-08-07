<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\ContentFiles;

class ContentFilesController extends Controller
{
    public function upload_file(Request $request)
    {
        try {
            $this->start_transact();

            $post = $request->all();

            $fileUpload = $this->upload($request, 'message_file');
            if (isset($fileUpload['success']) && $fileUpload['success']) {
                $post['file_name'] = $fileUpload['file_name'];
                $post['file_path'] = $fileUpload['file_path'];

                $result = (new ContentFiles())->create_file($post);

                $res = [
                    'message' => $result['message'],
                    'status' => $result['success'],
                ];

                if (isset($result['success']) && $result['success']) {
                    $this->commit_transact();
                    $res['file_id'] = $result['file_id'];
                }
            } else {
                $res = [
                    'message' => $fileUpload['message'],
                    'status' => false,
                ];
            }
        } catch (\Exception $e) {
            $this->rollback_transact();
            Log::error(__METHOD__ . ' ' . $e->getMessage());

            $res = [
                'message' => 'An error occurred while uploading the file.',
                'status' => false,
            ];
        } finally {
            $this->commit_transact();
        }

        return $this->_response($res);
    }
}
