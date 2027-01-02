<?php

namespace App\Modules\TransactionModules\v1\Payroll\Contracts;

use App\Modules\TransactionModules\v1\Payroll\Models\EmployeeSalaryStructure;
use App\Modules\TransactionModules\v1\Payroll\Models\MonthlyAttendanceSummary;
use App\Modules\TransactionModules\v1\Payroll\Models\PayrollRun;
use App\Modules\TransactionModules\v1\Payroll\Models\Payslip;
use App\Support\AuditContext;

interface PayrollServiceInterface
{
    public function adjustPayslip(string $payslipId, array $items, string $reason, AuditContext $ctx): Payslip;

    public function updateAttendance(array $data, string $reason, AuditContext $ctx): MonthlyAttendanceSummary;

    public function storeSalaryStructure(string $employeeId, array $data, string $reason, AuditContext $ctx): EmployeeSalaryStructure;

    public function approveRun(string $runId, AuditContext $ctx, ?bool $requireMakerChecker = null): PayrollRun;

    public function finalizeRun(string $runId, AuditContext $ctx, ?bool $requireMakerChecker = null): PayrollRun;

    public function disburseRun(string $runId, array $data, AuditContext $ctx): array;

    public function voidRun(string $runId, string $reason, AuditContext $ctx): PayrollRun;
}
