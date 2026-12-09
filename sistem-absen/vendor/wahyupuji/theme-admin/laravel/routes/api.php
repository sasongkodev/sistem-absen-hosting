<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use WahyuPuji\ThemeAdmin\Http\Controllers\AdminDashboardController;
use WahyuPuji\ThemeAdmin\Http\Controllers\AdminEmployeeController;
use WahyuPuji\ThemeAdmin\Http\Controllers\AdminLeaveController;
use WahyuPuji\ThemeAdmin\Http\Controllers\AdminReportController;
use WahyuPuji\ThemeAdmin\Http\Controllers\AdminShiftController;
use WahyuPuji\ThemeAdmin\Http\Controllers\AuthController;
use WahyuPuji\ThemeAdmin\Http\Controllers\EmployeeAttendanceController;
use WahyuPuji\ThemeAdmin\Http\Controllers\EmployeeLeaveController;
use WahyuPuji\ThemeAdmin\Http\Controllers\EmployeeScheduleController;

$prefix = trim((string) config('theme-admin.prefix', ''), '/');
$apiPrefix = $prefix !== '' ? $prefix.'/api' : 'api';
$middleware = config('theme-admin.middleware', ['web']);

// Session-backed JSON endpoints share the web middleware stack for CSRF protection.
Route::prefix($apiPrefix)
    ->middleware($middleware)
    ->group(function (): void {
        Route::post('/login', [AuthController::class, 'login'])->name('theme-admin.api.login');
        Route::post('/logout', [AuthController::class, 'logout'])->name('theme-admin.api.logout');
        Route::get('/me', [AuthController::class, 'me'])->name('theme-admin.api.me');
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('theme-admin.api.forgot-password');
        Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('theme-admin.api.reset-password');

        Route::prefix('employee')
            ->middleware('role:karyawan')
            ->group(function (): void {
                Route::get('/dashboard', [EmployeeAttendanceController::class, 'dashboard']);
                Route::post('/attendance/clock-in', [EmployeeAttendanceController::class, 'clockIn']);
                Route::post('/attendance/clock-out', [EmployeeAttendanceController::class, 'clockOut']);
                Route::get('/attendance/history', [EmployeeAttendanceController::class, 'history']);
                Route::get('/schedule', [EmployeeScheduleController::class, 'index']);
                Route::get('/leave-requests', [EmployeeLeaveController::class, 'index']);
                Route::post('/leave-requests', [EmployeeLeaveController::class, 'store']);
                Route::delete('/leave-requests/{leaveRequest}', [EmployeeLeaveController::class, 'destroy']);
            });

        Route::prefix('admin')
            ->middleware('role:admin')
            ->group(function (): void {
                Route::get('/dashboard', [AdminDashboardController::class, 'index']);

                Route::get('/divisions', [AdminEmployeeController::class, 'divisions']);
                Route::get('/employees', [AdminEmployeeController::class, 'index']);
                Route::post('/employees', [AdminEmployeeController::class, 'store']);
                Route::put('/employees/{user}', [AdminEmployeeController::class, 'update']);
                Route::delete('/employees/{user}', [AdminEmployeeController::class, 'destroy']);

                Route::get('/shifts', [AdminShiftController::class, 'index']);
                Route::post('/shifts', [AdminShiftController::class, 'store']);
                Route::put('/shifts/{shift}', [AdminShiftController::class, 'update']);

                Route::get('/office-locations', [AdminShiftController::class, 'officeLocations']);
                Route::post('/office-locations', [AdminShiftController::class, 'storeOfficeLocation']);
                Route::put('/office-locations/{officeLocation}', [AdminShiftController::class, 'updateOfficeLocation']);

                Route::get('/leave-requests', [AdminLeaveController::class, 'index']);
                Route::patch('/leave-requests/{leaveRequest}', [AdminLeaveController::class, 'update']);

                Route::get('/attendances/{attendance}/photo', [AdminReportController::class, 'photo']);
                Route::get('/reports/export', [AdminReportController::class, 'export']);
            });
    });
