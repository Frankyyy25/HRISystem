<?php

namespace App\Http\Controllers\users;

use App\Http\Controllers\Controller;
use App\Models\Users;

use App\Http\Requests\CommonRequest;
use App\Http\Resources\users\GetUserDetailsResource;

use App\Enums\EndpointGroups;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

class GetUserDetailsController extends Controller
{
    /**
     * @apiResource App\Http\Resources\users\GetUserDetailsResource
     */
    #[Group(EndpointGroups::USERS->value)]
    #[Endpoint('Get User Details', 'This endpoint is to retrieve the user details to use for profile settings.', true)]
    public function __invoke(CommonRequest $request)
    {
        //
        try {
            $post = $request->validated();

            $result = (new Users)->getDetails($post);
            if (!$result['success']) {
                throw new \Exception('User details not found.');
            }

            $res = [
                'data' => $result['data']->toArray(),
                'status' => true,
            ];
        } catch (\Exception $e) {
            $res = [
                'message' => $e->getMessage(),
                'status' => false,
            ];
        }

        return new GetUserDetailsResource($res);
    }
}
