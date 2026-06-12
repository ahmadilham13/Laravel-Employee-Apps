<?php

use App\Http\Controllers\Admin\AttendanceLogController;
use App\Http\Controllers\Admin\ContractController;
use App\Http\Controllers\Admin\LeaveRequestController as AdminLeaveRequestController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WorkingHourController as AdminWorkingHourController;
use App\Http\Controllers\Employee\AttendanceController as EmployeeAttendanceController;
use App\Http\Controllers\Employee\LeaveRequestController as EmployeeLeaveRequestController;
use App\Http\Controllers\Employee\WorkingHourController as EmployeeWorkingHourController;
use App\Http\Controllers\ProfileController;
use App\Services\LeaveRequestService;
use Carbon\Carbon;
use Illuminate\Http\Request;

Route::redirect('/', '/dashboard');

Route::get('/dashboard', function (Request $request) {
    $user = auth()->user();
    $calendarData = null;

    $monthInput = $request->input('month', now()->format('Y-m'));
    try {
        $parsedDate = Carbon::createFromFormat('Y-m', $monthInput);
    } catch (Exception $e) {
        $monthInput = now()->format('Y-m');
        $parsedDate = Carbon::createFromFormat('Y-m', $monthInput);
    }

    $year = $parsedDate->year;
    $month = $parsedDate->month;

    if ($user->contract_id || $user->attendances()->exists()) {
        $attendances = $user->attendances()
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->get();

        $leaves = app(LeaveRequestService::class)
            ->getApprovedLeavesForUserInMonth($user->id, $year, $month);

        $calendarData = [
            'monthInput' => $monthInput,
            'year' => $year,
            'month' => $month,
            'daysInMonth' => $parsedDate->daysInMonth,
            'attendances' => $attendances,
            'leaves' => $leaves,
        ];
    }

    $chartData = null;
    if ($user->can('manage-attendance')) {
        $weekInput = $request->input('week', now()->format('Y-\WW'));
        $weekYear = (int) substr($weekInput, 0, 4);
        $weekNumber = (int) substr($weekInput, 6);
        
        $startDate = \Carbon\Carbon::now()->setISODate($weekYear, $weekNumber)->startOfWeek();
        $endDate = \Carbon\Carbon::now()->setISODate($weekYear, $weekNumber)->endOfWeek();

        $employeeStats = \App\Models\Attendance::with('user')
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->selectRaw('user_id, SUM(work_duration_minutes) as total_work, SUM(overtime_minutes) as total_overtime, SUM(deficit_minutes) as total_deficit')
            ->groupBy('user_id')
            ->get();

        $labels = [];
        $workData = [];
        $overtimeData = [];
        $deficitData = [];

        foreach ($employeeStats as $stat) {
            $labels[] = $stat->user->name ?? 'Unknown';
            $workData[] = round($stat->total_work / 60, 2);
            $overtimeData[] = round($stat->total_overtime / 60, 2);
            $deficitData[] = round($stat->total_deficit / 60, 2);
        }

        $chartData = [
            'labels' => $labels,
            'workData' => $workData,
            'overtimeData' => $overtimeData,
            'deficitData' => $deficitData,
            'weekInput' => $weekInput,
            'startDate' => $startDate->format('d M Y'),
            'endDate' => $endDate->format('d M Y'),
        ];
    }

    return view('dashboard', compact('calendarData', 'chartData'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Employee Attendance
    Route::get('/attendance', [EmployeeAttendanceController::class, 'index'])->middleware('permission:view-attendance')->name('attendance.index');
    Route::post('/attendance/checkin', [EmployeeAttendanceController::class, 'checkin'])->middleware('permission:view-attendance')->name('attendance.checkin');
    Route::post('/attendance/checkout', [EmployeeAttendanceController::class, 'checkout'])->middleware('permission:view-attendance')->name('attendance.checkout');

    // Employee Leave Requests
    Route::middleware('permission:request-leaves')->group(function () {
        Route::get('/leave-requests', [EmployeeLeaveRequestController::class, 'index'])->name('leave-requests.index');
        Route::get('/leave-requests/create', [EmployeeLeaveRequestController::class, 'create'])->name('leave-requests.create');
        Route::post('/leave-requests', [EmployeeLeaveRequestController::class, 'store'])->name('leave-requests.store');
        Route::delete('/leave-requests/{leaveRequest}', [EmployeeLeaveRequestController::class, 'destroy'])->name('leave-requests.destroy');
    });

    // Employee Working Hours Summary
    Route::get('/working-hours', [EmployeeWorkingHourController::class, 'index'])->middleware('permission:view-attendance')->name('employee.working-hours.index');
});

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    // Users
    Route::get('/users', [UserController::class, 'index'])->middleware('permission:view-users')->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->middleware('permission:create-users')->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->middleware('permission:create-users')->name('users.store');
    Route::post('/users/{user}/resend-verification', [UserController::class, 'resendVerification'])->middleware('permission:edit-users')->name('users.resend-verification');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->middleware('permission:edit-users')->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->middleware('permission:edit-users')->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->middleware('permission:delete-users')->name('users.destroy');

    // Roles
    Route::get('/roles', [RoleController::class, 'index'])->middleware('permission:view-roles')->name('roles.index');
    Route::get('/roles/create', [RoleController::class, 'create'])->middleware('permission:create-roles')->name('roles.create');
    Route::post('/roles', [RoleController::class, 'store'])->middleware('permission:create-roles')->name('roles.store');
    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->middleware('permission:edit-roles')->name('roles.edit');
    Route::put('/roles/{role}', [RoleController::class, 'update'])->middleware('permission:edit-roles')->name('roles.update');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->middleware('permission:delete-roles')->name('roles.destroy');

    // Permissions
    Route::get('/permissions', [PermissionController::class, 'index'])->middleware('permission:view-permissions')->name('permissions.index');
    Route::post('/permissions', [PermissionController::class, 'store'])->middleware('permission:create-permissions')->name('permissions.store');
    Route::delete('/permissions/{permission}', [PermissionController::class, 'destroy'])->middleware('permission:create-permissions')->name('permissions.destroy');

    // Contracts
    Route::get('/contracts', [ContractController::class, 'index'])->middleware('permission:view-contracts')->name('contracts.index');
    Route::get('/contracts/create', [ContractController::class, 'create'])->middleware('permission:create-contracts')->name('contracts.create');
    Route::post('/contracts', [ContractController::class, 'store'])->middleware('permission:create-contracts')->name('contracts.store');
    Route::get('/contracts/{id}/edit', [ContractController::class, 'edit'])->middleware('permission:edit-contracts')->name('contracts.edit');
    Route::put('/contracts/{id}', [ContractController::class, 'update'])->middleware('permission:edit-contracts')->name('contracts.update');
    Route::delete('/contracts/{id}', [ContractController::class, 'destroy'])->middleware('permission:delete-contracts')->name('contracts.destroy');

    // Settings
    Route::get('/settings', [SettingController::class, 'edit'])->middleware('permission:manage-settings')->name('settings.edit');
    Route::put('/settings', [SettingController::class, 'update'])->middleware('permission:manage-settings')->name('settings.update');

    // Attendance Monitoring Logs (Admin)
    Route::get('/attendance-logs', [AttendanceLogController::class, 'index'])->middleware('permission:manage-attendance')->name('attendance-logs.index');
    Route::get('/attendance-logs/{attendance}/edit', [AttendanceLogController::class, 'edit'])->middleware('permission:manage-attendance')->name('attendance-logs.edit');
    Route::put('/attendance-logs/{attendance}', [AttendanceLogController::class, 'update'])->middleware('permission:manage-attendance')->name('attendance-logs.update');
    
    Route::get('/working-hours', [AdminWorkingHourController::class, 'index'])->middleware('permission:manage-attendance')->name('working-hours.index');
    Route::get('/working-hours/export', [AdminWorkingHourController::class, 'export'])->middleware('permission:manage-attendance')->name('working-hours.export');
    Route::get('/working-hours/{id}', [AdminWorkingHourController::class, 'show'])->middleware('permission:manage-attendance')->name('working-hours.show');

    // System Logs
    Route::get('/activity-logs', [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->middleware('permission:view-logs')->name('activity-logs.index');

    // Leave Request Management (HRD)
    Route::middleware('permission:approve-leaves')->group(function () {
        Route::get('/leave-requests', [AdminLeaveRequestController::class, 'index'])->name('leave-requests.index');
        Route::post('/leave-requests/{leaveRequest}/approve', [AdminLeaveRequestController::class, 'approve'])->name('leave-requests.approve');
        Route::post('/leave-requests/{leaveRequest}/reject', [AdminLeaveRequestController::class, 'reject'])->name('leave-requests.reject');
    });
});

require __DIR__.'/auth.php';
