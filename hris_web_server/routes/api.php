<?php


// Samples
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;

Route::get('/ping', function (): JsonResponse {
    return response()->json(['message' => 'pong from Laravel']);
});

use App\Http\Controllers\ContentFilesController;

use App\Http\Middleware\LoginTokenMiddleware;
use App\Http\Middleware\AdminAccountTypeOnlyMiddleware;
use App\Http\Middleware\SuperAccountsTypeOnlyMiddleware;

// - employees
use App\Http\Controllers\employees\AddEmployeeController;
use App\Http\Controllers\employees\ApplicationForLeaveController;
use App\Http\Controllers\employees\GetEmployeeDetailsController;
use App\Http\Controllers\employees\GenerateEmployeeAccountController;
use App\Http\Controllers\employees\GetEmployeesListsController;
use App\Http\Controllers\employees\GetEmployeeBasicDetailsController;
use App\Http\Controllers\employees\GetEmployeesLeaveRequestsListController;
use App\Http\Controllers\employees\UpdateLeaveRequestApplicationStatusController;
use App\Http\Controllers\employees\GetLeaveRequestDetailsController;
use App\Http\Controllers\employees\GetLeavesSummaryReportController;
use App\Http\Controllers\employees\UpdateEmployeeDetailsController;
use App\Http\Controllers\employees\DeleteOtherFilesController;
use App\Http\Controllers\employees\GetMyLeavesController;
use App\Http\Controllers\employees\CancelLeaveRequestController;

// - users
use App\Http\Controllers\users\GetUserDetailsController;
use App\Http\Controllers\users\UpdateUserDetailsController;

// - common
use App\Http\Controllers\common\AuthController;
use App\Http\Controllers\common\GetNotificationsController;

Route::prefix('files')->group(function () {
    Route::post('message_upload', [ContentFilesController::class, 'upload_file']);
});

Route::prefix('common')->group(function () {
    Route::post('login', AuthController::class);

    Route::middleware(LoginTokenMiddleware::class)->group(function () {
        Route::post('get-notifications', GetNotificationsController::class);
    });
});

Route::prefix('employees')->group(function () {
    Route::post('add-employee', AddEmployeeController::class);
    Route::post('generate-account', GenerateEmployeeAccountController::class);
    Route::post('update-employee-details', UpdateEmployeeDetailsController::class);

    Route::middleware(LoginTokenMiddleware::class)->group(function () {
        Route::post('apply-for-leave', ApplicationForLeaveController::class);
        Route::post('get-basic-info', GetEmployeeBasicDetailsController::class);
        Route::post('get-leave-requests-lists', GetEmployeesLeaveRequestsListController::class);
        Route::post('get-leave-requests-details', GetLeaveRequestDetailsController::class);
        Route::post('get-leaves-summary-report', GetLeavesSummaryReportController::class);
        Route::post('get-employee-details', GetEmployeeDetailsController::class);
        Route::post('delete-other-files', DeleteOtherFilesController::class);
        Route::post('get-my-leaves', GetMyLeavesController::class);
        Route::post('cancel-leave-request', CancelLeaveRequestController::class);

        Route::middleware(AdminAccountTypeOnlyMiddleware::class)->group(function () {
            Route::post('get-employees-lists', GetEmployeesListsController::class);
        });

        Route::middleware(SuperAccountsTypeOnlyMiddleware::class)->group(function () {
            Route::post('update-leave-request-status', UpdateLeaveRequestApplicationStatusController::class);
        });
    });
});

Route::prefix('users')->group(function () {
    Route::middleware(LoginTokenMiddleware::class)->group(function () {
        Route::post('get-user-details', GetUserDetailsController::class);
        Route::post('update-user-details', UpdateUserDetailsController::class);
    });
});
