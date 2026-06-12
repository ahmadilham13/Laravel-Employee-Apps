<?php

use App\Http\Controllers\Api\V1\LoginController;
use App\Http\Controllers\Api\V1\UserAttendanceController;
use App\Http\Controllers\Api\V1\UserLeaveRequestController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('v1')->group(function () {
    // Public routes
    Route::post('/login', [LoginController::class, 'login']);

    // Protected routes (requires Sanctum token)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [LoginController::class, 'logout']);

        Route::get('/user', [UserAttendanceController::class, 'me']);
        Route::post('/user/profile-photo', [\App\Http\Controllers\Api\V1\UserProfileController::class, 'updatePhoto']);
        
        Route::post('/attendance/checkin', [UserAttendanceController::class, 'checkin'])->middleware('permission:view-attendance');
        Route::post('/attendance/checkout', [UserAttendanceController::class, 'checkout'])->middleware('permission:view-attendance');
        Route::get('/attendance/logs', [UserAttendanceController::class, 'logs'])->middleware('permission:view-attendance');
        Route::get('/working-hours', [UserAttendanceController::class, 'workingHours'])->middleware('permission:view-attendance');

        Route::get('/leave-requests', [UserLeaveRequestController::class, 'index'])->middleware('permission:request-leaves');
        Route::post('/leave-requests', [UserLeaveRequestController::class, 'store'])->middleware('permission:request-leaves');
        Route::post('/leave-requests/{leaveRequest}/cancel', [UserLeaveRequestController::class, 'cancel'])->middleware('permission:request-leaves');
    });
});
