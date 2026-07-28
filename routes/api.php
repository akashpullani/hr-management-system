<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\HRDashboardController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SalaryController;
use Illuminate\Support\Facades\Route;

/*

 Authentication

*/

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function () {
        return auth()->user();
    });

});

/*

 HR Routes

*/

Route::middleware([
    'auth:sanctum',
    'role:1',
])->group(function () {

    /*
    | Roles
    */

    Route::get('/roles', [RoleController::class, 'index']);
    Route::get('/roles/{id}', [RoleController::class, 'show']);

    /*
    | Departments
    */

    Route::apiResource('departments', DepartmentController::class);

    /*
    | Designations
    */

    Route::apiResource('designations', DesignationController::class);

    /*
    | Employees
    */

    Route::apiResource('employees', EmployeeController::class);

    Route::patch(
        'employees/{id}/activate',
        [EmployeeController::class, 'activate']
    );

    /*
    | Leave Types
    */

    Route::apiResource('leave-types', LeaveTypeController::class);

    /*
    | Holidays
    */

    Route::apiResource('holidays', HolidayController::class);

    /*
    | Salaries
    */

    Route::post(
        '/employee-salaries',
        [SalaryController::class, 'store']
    );

    Route::get(
        '/employee-salaries/{employeeId}',
        [SalaryController::class, 'show']
    );

    Route::get(
        '/employee-salaries/history/{employeeId}',
        [SalaryController::class, 'history']
    );

    /*
    | Payroll
    */

    Route::post(
        '/payrolls/generate',
        [PayrollController::class, 'generate']
    );

    Route::get(
        '/payrolls',
        [PayrollController::class, 'index']
    );

    Route::get(
        '/payrolls/export',
        [PayrollController::class, 'export']
    );

    /*
    | Leave Requests
    */

    Route::get(
        '/leave-requests',
        [LeaveRequestController::class, 'index']
    );

    Route::get(
        '/leave-requests/{id}',
        [LeaveRequestController::class, 'show']
    );

    Route::patch(
        '/leave-requests/{id}/approve',
        [LeaveRequestController::class, 'approve']
    );

    Route::patch(
        '/leave-requests/{id}/reject',
        [LeaveRequestController::class, 'reject']
    );

    Route::get('hr/dashboard', [HRDashboardController::class, 'index']
    );

});

/*

 Employee Routes

*/

Route::middleware(['auth:sanctum', 'role:2'])->group(function () {

    /*
    | Dashboard
    */

    Route::get(
        '/employee/dashboard',
        [DashboardController::class, 'employeeDashboard']
    );

    // update their own profile
    Route::put(
        '/employee/profile',
        [EmployeeController::class, 'updateProfile']
    );

    /*
    | Payroll
    */

    Route::get(
        '/my-payrolls',
        [PayrollController::class, 'myPayrolls']
    );

    Route::get(
        '/my-payrolls/{payrollId}/download',
        [PayrollController::class, 'downloadMyPayroll']
    );

    Route::get(
        'employee/notifications',
        [NotificationController::class, 'index']
    );

    Route::patch(
        'employee/notifications/{notificationId}/read',
        [NotificationController::class, 'markAsRead']
    );

    Route::patch(
        'employee/notifications/read-all',
        [NotificationController::class, 'markAllAsRead']
    );

    Route::patch(
        'employee/notifications/read-all',
        [NotificationController::class, 'markAllAsRead']
    );

    Route::delete(
        'employee/notifications/{notificationId}',
        [NotificationController::class, 'destroy']
    );

});

Route::middleware('auth:santum')->group(function () {

    /*
        | Leave Requests
        */

    Route::post(
        '/leave-requests',
        [LeaveRequestController::class, 'store']
    );

});
