<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\LoginTokens;
use App\Models\EmployeesPersonalInfo;
use App\Models\Users;

class LoginTokenMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (is_null($request->post('login_token'))) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid access.',
            ]);
        }

        $token = $request->post('login_token');

        $result = (new LoginTokens)->validateToken($token);
        if (!$result['success']) {
            return response()->json([
                'status' => false,
                'message' => $result['message'],
            ]);
        }
        $user_id = $result['user_id'];

        $empDetails = (new EmployeesPersonalInfo)->getEmployeeIdByUserId($user_id);
        if ($empDetails['success']) {
            $request->merge(['employee_id' => $empDetails['employee_id']]);
        }

        // - get account type
        $result = (new Users)->getAccountType($user_id);
        if ($result['success']) {
            $request->merge(['account_type' => $result['account_type']]);
        }

        $request->merge(['user_id' => $user_id]);

        return $next($request);
    }
}
