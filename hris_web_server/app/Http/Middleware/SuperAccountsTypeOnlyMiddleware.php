<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SuperAccountsTypeOnlyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $accountTypes = [
            ACCOUNT_TYPE_ADMIN,
            ACCOUNT_TYPE_HEAD_ADMIN,
            ACCOUNT_TYPE_DEPT_HEAD,
        ];

        if (!in_array($request->account_type, $accountTypes)) {
            write_log('AdminAccountTypeOnlyMiddleware Error: Account type restriction error. not super account type', 'error');

            return response()->json([
                'status' => false,
                'message' => 'Invalid access.',
            ]);
        }

        return $next($request);
    }
}
