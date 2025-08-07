<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;
use App\Models\Organizations;
use Illuminate\Support\Facades\Log;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Inertia::share([
            'userSession' => function () {
                $session = session('user');

                if (!isset($session)) {
                    return null;
                }

                return $session;
            },
            'userData' => function () {
                $session = session('user');

                if (!isset($session)) {
                    return null;
                }

                $user_id = $session['user_id'];
                $account_type = $session['account_type'];

                $user_details = null;

                if ($account_type == ACCOUNT_TYPE_ADMIN) {
                    $user_details = (new Organizations())->organizations_details(['user_id' => $user_id]);
                }

                Log::info('user_details: ' . json_encode($user_details));
                Log::info('session: ' . json_encode($session));


                return $user_details;
            },
        ]);
    }
}
