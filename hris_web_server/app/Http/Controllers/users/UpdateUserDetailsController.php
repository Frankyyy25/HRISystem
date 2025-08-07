<?php

namespace App\Http\Controllers\users;

use App\Http\Controllers\Controller;
use App\Models\Users;

use App\Http\Requests\users\UpdateUserDetailsRequest;
use App\Http\Resources\CommonResource;

use App\Enums\EndpointGroups;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

class UpdateUserDetailsController extends Controller
{
    /**
     * @apiResource App\Http\Resources\CommonResource
     */
    #[Group(EndpointGroups::USERS->value)]
    #[Endpoint('Update User Details', 'This endpoint is to update the user details settings.', true)]
    public function __invoke(UpdateUserDetailsRequest $request)
    {
        //
        try {
            $this->start_transact();

            $post = $request->validated();
            $user_id = $request->user_id;

            $post['account_type'] = $post['user_account_type'];

            if (empty($post['password'])) {
                unset($post['password']);
            }

            $result = (new Users)->updateUserDetails($user_id, $post);
            if (!$result['success']) {
                throw new \Exception($result['message']);
            }

            $this->commit_transact();
            $res = [
                'message' => 'User details updated successfully. You will be automatically logged out in a few seconds.',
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
