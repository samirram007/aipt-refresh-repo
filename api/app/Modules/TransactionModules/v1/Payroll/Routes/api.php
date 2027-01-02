<?php

use App\Modules\TransactionModules\v1\Payroll\Controllers\Api\PayrollController;
use Illuminate\Support\Facades\Route;

Route::middleware(['jwt.cookies', 'audit.context'])->prefix('payroll')->group(function () {
    Route::post('runs/process', [PayrollController::class, 'process']);
    Route::get('runs', [PayrollController::class, 'runs']);
    Route::get('runs/{id}', [PayrollController::class, 'showRun']);
    Route::get('runs/{id}/payslips', [PayrollController::class, 'runPayslips']);
    Route::get('payslips', [PayrollController::class, 'payslips']);
    Route::get('payslips/{id}', [PayrollController::class, 'showPayslip']);
    Route::patch('payslips/{id}/adjust', [PayrollController::class, 'adjustPayslip']);
    Route::post('runs/{id}/approve', [PayrollController::class, 'approveRun']);
    Route::post('runs/{id}/finalize', [PayrollController::class, 'finalizeRun']);
    Route::post('runs/{id}/disburse', [PayrollController::class, 'disburseRun']);
    Route::post('runs/{id}/void', [PayrollController::class, 'voidRun']);

    Route::get('attendance', [PayrollController::class, 'attendanceSummaries']);
    Route::patch('attendance', [PayrollController::class, 'updateAttendance']);
    Route::get('salary-structures', [PayrollController::class, 'salaryStructures']);
    Route::post('employees/{id}/salary-structures', [PayrollController::class, 'storeSalaryStructure']);

    Route::get('audit-logs', [PayrollController::class, 'auditLogs']);

    Route::get('departments', [PayrollController::class, 'departments']);
    Route::post('departments', [PayrollController::class, 'storeDepartment']);
    Route::patch('departments/{id}', [PayrollController::class, 'updateDepartment']);
    Route::delete('departments/{id}', [PayrollController::class, 'destroyDepartment']);

    Route::get('designations', [PayrollController::class, 'designations']);
    Route::post('designations', [PayrollController::class, 'storeDesignation']);
    Route::patch('designations/{id}', [PayrollController::class, 'updateDesignation']);
    Route::delete('designations/{id}', [PayrollController::class, 'destroyDesignation']);

    Route::get('employees', [PayrollController::class, 'employees']);
    Route::post('employees', [PayrollController::class, 'storeEmployee']);
    Route::match(['put', 'patch'], 'employees/{id}', [PayrollController::class, 'updateEmployee']);
    Route::delete('employees/{id}', [PayrollController::class, 'destroyEmployee']);

    Route::get('pay-heads', [PayrollController::class, 'payHeads']);
    Route::post('pay-heads', [PayrollController::class, 'storePayHead']);
    Route::match(['put', 'patch'], 'pay-heads/{id}', [PayrollController::class, 'updatePayHead']);
    Route::delete('pay-heads/{id}', [PayrollController::class, 'destroyPayHead']);

    Route::get('attendance-types', [PayrollController::class, 'attendanceTypes']);
    Route::post('attendance-types', [PayrollController::class, 'storeAttendanceType']);
    Route::patch('attendance-types/{id}', [PayrollController::class, 'updateAttendanceType']);
    Route::delete('attendance-types/{id}', [PayrollController::class, 'destroyAttendanceType']);

    Route::get('statutory-slabs', [PayrollController::class, 'statutorySlabs']);
    Route::post('statutory-slabs', [PayrollController::class, 'storeStatutorySlab']);
    Route::patch('statutory-slabs/{id}', [PayrollController::class, 'updateStatutorySlab']);
    Route::delete('statutory-slabs/{id}', [PayrollController::class, 'destroyStatutorySlab']);

    Route::get('employee-loans', [PayrollController::class, 'employeeLoans']);
    Route::post('employee-loans', [PayrollController::class, 'storeEmployeeLoan']);
    Route::patch('employee-loans/{id}', [PayrollController::class, 'updateEmployeeLoan']);
    Route::delete('employee-loans/{id}', [PayrollController::class, 'destroyEmployeeLoan']);
});
