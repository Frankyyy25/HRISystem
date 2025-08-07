<?php

namespace App\Http\Controllers\common;

use App\Http\Controllers\Controller;
use App\Models\Users;
use App\Models\LoginTokens;

use App\Http\Requests\common\AuthRequest;
use App\Http\Resources\common\AuthResource;

use App\Enums\EndpointGroups;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

class AuthController extends Controller
{
    /**
     * @apiResource App\Http\Resources\common\AuthResource
     */
    #[Group(EndpointGroups::COMMON->value)]
    #[Endpoint('Login Auth', 'This endpoint is for login authentication for the user.', false)]
    public function __invoke(AuthRequest $request)
    {
        try {
            $post = $request->validated();

            $email = $post['email'];
            $password = $post['password'];

            $Users = new Users();

            $result = $Users->getDetails(['email' => $email]);

            if (!$result['success']) {
                throw new \Exception('Valid email or password');
            }

            $user_details = $result['data']->toArray();

            if (!$Users->confirmPassword($user_details['id'], $password)) {
                throw new \Exception('Invalid email or password');
            }

           $user_id = $user_details['id'];

$loginTokens = new LoginTokens();
$loginTokenResult = $loginTokens->getToken($user_id);

// If token doesn't exist, create one
if (!$loginTokenResult['success']) {
    $loginTokenResult = $loginTokens->createToken($user_id);

    if (!$loginTokenResult['success']) {
        throw new \Exception('Login failed, please try again: ' . $loginTokenResult['message']);
    }
}

            $login_token = $loginTokenResult['token'];

            $res = [
                'users_data' => [
                    'account_type' => $user_details['account_type'],
                    'login_token' => $login_token,
                    'email' => $email,
                ],
                'status' => true,
            ];
        } catch (\Exception $e) {
            $res = [
                'message' => $e->getMessage(),
                'status' => false,
            ];
        }

        return new AuthResource($res);
    }
}
