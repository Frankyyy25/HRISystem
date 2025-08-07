<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAccountTypeOnlyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->account_type !== ACCOUNT_TYPE_ADMIN) {
            write_log('AdminAccountTypeOnlyMiddleware Error: Account type restriction error. not admin', 'error');

            return response()->json([
                'status' => false,
                'message' => 'Invalid access.',
            ]);
        }

        return $next($request);
    }
}
