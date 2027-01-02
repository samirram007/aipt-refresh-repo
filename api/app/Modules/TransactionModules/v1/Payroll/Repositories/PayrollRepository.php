<?php

namespace App\Modules\TransactionModules\v1\Payroll\Repositories;

use App\Modules\TransactionModules\v1\Payroll\Contracts\PayrollRepositoryInterface;
use App\Modules\TransactionModules\v1\Payroll\Models\AttendanceType;
use App\Modules\TransactionModules\v1\Payroll\Models\Department;
use App\Modules\TransactionModules\v1\Payroll\Models\Designation;
use App\Modules\TransactionModules\v1\Payroll\Models\Employee;
use App\Modules\TransactionModules\v1\Payroll\Models\EmployeeLoan;
use App\Modules\TransactionModules\v1\Payroll\Models\EmployeeSalaryStructure;
use App\Modules\TransactionModules\v1\Payroll\Models\EmployeeSalaryStructureItem;
use App\Modules\TransactionModules\v1\Payroll\Models\MonthlyAttendanceSummary;
use App\Modules\TransactionModules\v1\Payroll\Models\PayHead;
use App\Modules\TransactionModules\v1\Payroll\Models\PayrollRun;
use App\Modules\TransactionModules\v1\Payroll\Models\Payslip;
use App\Modules\TransactionModules\v1\Payroll\Models\PayslipItem;
use App\Modules\TransactionModules\v1\Payroll\Models\StatutoryTaxSlab;
use App\Support\Crud\BaseRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PayrollRepository extends BaseRepository implements PayrollRepositoryInterface
{
    protected string $model = PayrollRun::class;

    public function runs(array $filters = []): Collection
    {
        return PayrollRun::query()
            ->with('payslips')
            ->when($filters['payPeriod'] ?? null, fn ($q, $value) => $q->where('pay_period', $value))
            ->when($filters['status'] ?? null, fn ($q, $value) => $q->where('status', $value))
            ->when($filters['companyId'] ?? null, fn ($q, $value) => $q->where('company_id', $value))
            ->orderByDesc('pay_period')
            ->get();
    }

    public function findRun(string $id): PayrollRun
    {
        return PayrollRun::query()
            ->with(['payslips.employee', 'payslips.items.payHead'])
            ->findOrFail($id);
    }

    public function runPayslips(string $runId): Collection
    {
        PayrollRun::query()->findOrFail($runId);

        return Payslip::query()
            ->with(['employee', 'items.payHead'])
            ->where('payroll_run_id', $runId)
            ->get();
    }

    public function payslips(array $filters = []): Collection
    {
        return Payslip::query()
            ->with(['employee', 'items.payHead'])
            ->when($filters['runId'] ?? null, fn ($q, $value) => $q->where('payroll_run_id', $value))
            ->when($filters['employeeId'] ?? null, fn ($q, $value) => $q->where('employee_id', $value))
            ->when($filters['payPeriod'] ?? null, fn ($q, $value) => $q->whereHas('payrollRun', fn ($inner) => $inner->where('pay_period', $value)))
            ->get();
    }

    public function findPayslip(string $id): Payslip
    {
        return Payslip::query()->with(['employee', 'items.payHead'])->findOrFail($id);
    }

    public function attendanceSummaries(array $filters = []): Collection
    {
        return MonthlyAttendanceSummary::query()
            ->when($filters['payPeriod'] ?? null, fn ($q, $value) => $q->where('pay_period', $value))
            ->when($filters['employeeId'] ?? null, fn ($q, $value) => $q->where('employee_id', $value))
            ->orderBy('pay_period')
            ->orderBy('employee_id')
            ->get();
    }

    public function salaryStructures(array $filters = []): Collection
    {
        return EmployeeSalaryStructure::query()
            ->with(['items.payHead', 'employee'])
            ->when($filters['employeeId'] ?? null, fn ($q, $value) => $q->where('employee_id', $value))
            ->orderByDesc('effective_from')
            ->get();
    }

    public function auditLogs(array $filters = []): Collection
    {
        return DB::table('payroll_audit_logs')
            ->when($filters['payPeriod'] ?? null, fn ($q, $value) => $q->where('pay_period', $value))
            ->when($filters['employeeId'] ?? null, fn ($q, $value) => $q->where('employee_id', $value))
            ->when($filters['entityType'] ?? null, fn ($q, $value) => $q->where('entity_type', $value))
            ->orderByDesc('performed_at')
            ->get();
    }

    public function departments(): Collection
    {
        return Department::query()->orderBy('name')->get();
    }

    public function findDepartment(string $id): Department
    {
        return Department::query()->findOrFail($id);
    }

    public function createDepartment(string $companyId, array $data): Department
    {
        return Department::query()->create([
            'company_id' => $companyId,
            'name' => (string) $data['name'],
            'cost_center_id' => $data['costCenterId'] ?? null,
        ]);
    }

    public function updateDepartment(string $id, array $data): Department
    {
        $record = Department::query()->findOrFail($id);
        if (array_key_exists('name', $data)) {
            $record->name = (string) $data['name'];
        }
        if (array_key_exists('costCenterId', $data)) {
            $record->cost_center_id = $data['costCenterId'];
        }
        $record->save();

        return $record->fresh();
    }

    public function deleteDepartment(string $id): void
    {
        Department::query()->findOrFail($id)->delete();
    }

    public function departmentInUse(string $id): bool
    {
        return Employee::query()->where('department_id', $id)->exists();
    }

    public function designations(): Collection
    {
        return Designation::query()->orderBy('name')->get();
    }

    public function findDesignation(string $id): Designation
    {
        return Designation::query()->findOrFail($id);
    }

    public function createDesignation(string $companyId, array $data): Designation
    {
        return Designation::query()->create([
            'company_id' => $companyId,
            'name' => (string) $data['name'],
        ]);
    }

    public function updateDesignation(string $id, array $data): Designation
    {
        $record = Designation::query()->findOrFail($id);
        if (array_key_exists('name', $data)) {
            $record->name = (string) $data['name'];
        }
        $record->save();

        return $record->fresh();
    }

    public function deleteDesignation(string $id): void
    {
        Designation::query()->findOrFail($id)->delete();
    }

    public function designationInUse(string $id): bool
    {
        return Employee::query()->where('designation_id', $id)->exists();
    }

    public function employees(array $filters = []): Collection
    {
        return Employee::query()
            ->when($filters['status'] ?? null, fn ($q, $value) => $q->where('status', strtoupper((string) $value)))
            ->when($filters['departmentId'] ?? null, fn ($q, $value) => $q->where('department_id', $value))
            ->orderBy('employee_code')
            ->get();
    }

    public function findEmployee(string $id): Employee
    {
        return Employee::query()->findOrFail($id);
    }

    public function createEmployee(string $companyId, array $data): Employee
    {
        return Employee::query()->create($this->mapEmployee($data, $companyId));
    }

    public function updateEmployee(string $id, array $data): Employee
    {
        $record = Employee::query()->findOrFail($id);
        $record->fill($this->mapEmployee($data, $record->company_id, false));
        $record->save();

        return $record->fresh();
    }

    public function deleteEmployee(string $id): void
    {
        Employee::query()->findOrFail($id)->delete();
    }

    public function employeeHasHistory(string $id): bool
    {
        return Payslip::query()->where('employee_id', $id)->exists()
            || EmployeeSalaryStructure::query()->where('employee_id', $id)->exists();
    }

    public function payHeads(): Collection
    {
        return PayHead::query()->orderBy('sort_order')->orderBy('code')->get();
    }

    public function findPayHead(string $id): PayHead
    {
        return PayHead::query()->findOrFail($id);
    }

    public function createPayHead(string $companyId, array $data): PayHead
    {
        return PayHead::query()->create($this->mapPayHead($data, $companyId));
    }

    public function updatePayHead(string $id, array $data): PayHead
    {
        $record = PayHead::query()->findOrFail($id);
        $record->fill($this->mapPayHead($data, $record->company_id, false));
        $record->save();

        return $record->fresh();
    }

    public function deletePayHead(string $id): void
    {
        PayHead::query()->findOrFail($id)->delete();
    }

    public function payHeadInUse(string $id): bool
    {
        return EmployeeSalaryStructureItem::query()->where('pay_head_id', $id)->exists()
            || PayslipItem::query()->where('pay_head_id', $id)->exists();
    }

    public function attendanceTypes(): Collection
    {
        return AttendanceType::query()->orderBy('name')->get();
    }

    public function findAttendanceType(string $id): AttendanceType
    {
        return AttendanceType::query()->findOrFail($id);
    }

    public function createAttendanceType(string $companyId, array $data): AttendanceType
    {
        return AttendanceType::query()->create([
            'company_id' => $companyId,
            'name' => (string) $data['name'],
            'code' => strtoupper((string) $data['code']),
            'attendance_category' => strtoupper((string) ($data['attendanceCategory'] ?? 'PRESENT')),
            'unit' => strtoupper((string) ($data['unit'] ?? 'DAYS')),
            'pay_multiplier' => (float) ($data['payMultiplier'] ?? 1),
        ]);
    }

    public function updateAttendanceType(string $id, array $data): AttendanceType
    {
        $record = AttendanceType::query()->findOrFail($id);
        if (array_key_exists('name', $data)) {
            $record->name = (string) $data['name'];
        }
        if (array_key_exists('code', $data)) {
            $record->code = strtoupper((string) $data['code']);
        }
        if (array_key_exists('attendanceCategory', $data)) {
            $record->attendance_category = strtoupper((string) $data['attendanceCategory']);
        }
        if (array_key_exists('unit', $data)) {
            $record->unit = strtoupper((string) $data['unit']);
        }
        if (array_key_exists('payMultiplier', $data)) {
            $record->pay_multiplier = (float) $data['payMultiplier'];
        }
        $record->save();

        return $record->fresh();
    }

    public function deleteAttendanceType(string $id): void
    {
        AttendanceType::query()->findOrFail($id)->delete();
    }

    public function statutorySlabs(array $filters = []): Collection
    {
        return StatutoryTaxSlab::query()
            ->when($filters['taxType'] ?? null, fn ($q, $value) => $q->where('tax_type', strtoupper((string) $value)))
            ->when($filters['stateName'] ?? null, fn ($q, $value) => $q->where('state_name', $value))
            ->orderBy('tax_type')
            ->orderBy('min_amount')
            ->get();
    }

    public function findStatutorySlab(string $id): StatutoryTaxSlab
    {
        return StatutoryTaxSlab::query()->findOrFail($id);
    }

    public function createStatutorySlab(string $companyId, array $data): StatutoryTaxSlab
    {
        return StatutoryTaxSlab::query()->create([
            'company_id' => $companyId,
            'tax_type' => strtoupper((string) $data['taxType']),
            'state_name' => $data['stateName'] ?? null,
            'effective_from' => $data['effectiveFrom'] ?? now()->toDateString(),
            'min_amount' => (float) ($data['minAmount'] ?? 0),
            'max_amount' => $data['maxAmount'] ?? null,
            'tax_rate_percent' => (float) ($data['taxRatePercent'] ?? 0),
            'flat_tax_amount' => (float) ($data['flatTaxAmount'] ?? 0),
            'wage_ceiling' => $data['wageCeiling'] ?? null,
        ]);
    }

    public function updateStatutorySlab(string $id, array $data): StatutoryTaxSlab
    {
        $record = StatutoryTaxSlab::query()->findOrFail($id);
        $map = [
            'taxType' => 'tax_type',
            'stateName' => 'state_name',
            'effectiveFrom' => 'effective_from',
            'minAmount' => 'min_amount',
            'maxAmount' => 'max_amount',
            'taxRatePercent' => 'tax_rate_percent',
            'flatTaxAmount' => 'flat_tax_amount',
            'wageCeiling' => 'wage_ceiling',
        ];
        foreach ($map as $inputKey => $column) {
            if (! array_key_exists($inputKey, $data)) {
                continue;
            }
            $value = $data[$inputKey];
            if (in_array($inputKey, ['taxType', 'stateName'], true) && $value !== null) {
                $value = strtoupper((string) $value);
            }
            $record->{$column} = $value;
        }
        $record->save();

        return $record->fresh();
    }

    public function deleteStatutorySlab(string $id): void
    {
        StatutoryTaxSlab::query()->findOrFail($id)->delete();
    }

    public function employeeLoans(array $filters = []): Collection
    {
        return EmployeeLoan::query()
            ->when($filters['employeeId'] ?? null, fn ($q, $value) => $q->where('employee_id', $value))
            ->when($filters['status'] ?? null, fn ($q, $value) => $q->where('status', strtoupper((string) $value)))
            ->orderByDesc('created_at')
            ->get();
    }

    public function findEmployeeLoan(string $id): EmployeeLoan
    {
        return EmployeeLoan::query()->findOrFail($id);
    }

    public function createEmployeeLoan(string $companyId, array $data): EmployeeLoan
    {
        $principal = (float) $data['principalAmount'];
        $balance = isset($data['balanceAmount']) ? (float) $data['balanceAmount'] : $principal;

        return EmployeeLoan::query()->create([
            'company_id' => $companyId,
            'employee_id' => $data['employeeId'],
            'loan_ledger_id' => $data['loanLedgerId'] ?? null,
            'principal_amount' => $principal,
            'emi_amount' => (float) $data['emiAmount'],
            'balance_amount' => $balance,
            'start_period' => $data['startPeriod'],
            'status' => 'ACTIVE',
        ]);
    }

    public function updateEmployeeLoan(string $id, array $data): EmployeeLoan
    {
        $record = EmployeeLoan::query()->findOrFail($id);
        if (array_key_exists('loanLedgerId', $data)) {
            $record->loan_ledger_id = $data['loanLedgerId'];
        }
        if (array_key_exists('emiAmount', $data)) {
            $record->emi_amount = (float) $data['emiAmount'];
        }
        if (array_key_exists('balanceAmount', $data)) {
            $record->balance_amount = (float) $data['balanceAmount'];
        }
        if (array_key_exists('status', $data)) {
            $record->status = $data['status'];
        }
        $record->save();

        return $record->fresh();
    }

    public function deleteEmployeeLoan(string $id): void
    {
        EmployeeLoan::query()->findOrFail($id)->delete();
    }

    private function mapEmployee(array $input, ?string $companyId, bool $withCompany = true): array
    {
        $data = [
            'employee_code' => $input['employeeCode'] ?? $input['employee_code'] ?? null,
            'user_id' => $input['userId'] ?? $input['user_id'] ?? null,
            'account_ledger_id' => $input['accountLedgerId'] ?? $input['account_ledger_id'] ?? null,
            'department_id' => $input['departmentId'] ?? $input['department_id'] ?? null,
            'designation_id' => $input['designationId'] ?? $input['designation_id'] ?? null,
            'first_name' => $input['firstName'] ?? $input['first_name'] ?? null,
            'last_name' => $input['lastName'] ?? $input['last_name'] ?? null,
            'date_of_joining' => $input['dateOfJoining'] ?? $input['date_of_joining'] ?? null,
            'date_of_exit' => $input['dateOfExit'] ?? $input['date_of_exit'] ?? null,
            'work_state' => $input['workState'] ?? $input['work_state'] ?? null,
            'pan' => $input['pan'] ?? null,
            'uan' => $input['uan'] ?? null,
            'pf_number' => $input['pfNumber'] ?? $input['pf_number'] ?? null,
            'esi_number' => $input['esiNumber'] ?? $input['esi_number'] ?? null,
            'bank_account_no' => $input['bankAccountNo'] ?? $input['bank_account_no'] ?? null,
            'ifsc_code' => $input['ifscCode'] ?? $input['ifsc_code'] ?? null,
            'bank_name' => $input['bankName'] ?? $input['bank_name'] ?? null,
            'is_pf_applicable' => (bool) ($input['isPfApplicable'] ?? $input['is_pf_applicable'] ?? true),
            'is_esi_applicable' => (bool) ($input['isEsiApplicable'] ?? $input['is_esi_applicable'] ?? true),
            'is_pt_applicable' => (bool) ($input['isPtApplicable'] ?? $input['is_pt_applicable'] ?? true),
            'tax_regime' => strtoupper((string) ($input['taxRegime'] ?? $input['tax_regime'] ?? 'NEW')),
            'status' => strtoupper((string) ($input['status'] ?? 'ACTIVE')),
        ];
        if ($withCompany) {
            $data['company_id'] = $input['companyId'] ?? $input['company_id'] ?? $companyId;
        }
        $data = array_filter($data, fn ($value) => $value !== null || ! $withCompany);

        return $data;
    }

    private function mapPayHead(array $input, ?string $companyId, bool $withCompany = true): array
    {
        $data = [
            'name' => $input['name'] ?? null,
            'code' => strtoupper((string) ($input['code'] ?? '')),
            'pay_head_type' => strtoupper((string) ($input['payHeadType'] ?? $input['pay_head_type'] ?? 'EARNING')),
            'calculation_type' => strtoupper((string) ($input['calculationType'] ?? $input['calculation_type'] ?? 'FLAT_RATE')),
            'formula_expression' => $input['formulaExpression'] ?? $input['formula_expression'] ?? null,
            'is_pf_wage' => (bool) ($input['isPfWage'] ?? $input['is_pf_wage'] ?? false),
            'is_esi_wage' => (bool) ($input['isEsiWage'] ?? $input['is_esi_wage'] ?? false),
            'is_pt_wage' => (bool) ($input['isPtWage'] ?? $input['is_pt_wage'] ?? false),
            'is_taxable' => (bool) ($input['isTaxable'] ?? $input['is_taxable'] ?? true),
            'debit_ledger_id' => $input['debitLedgerId'] ?? $input['debit_ledger_id'] ?? null,
            'credit_ledger_id' => $input['creditLedgerId'] ?? $input['credit_ledger_id'] ?? null,
            'sort_order' => (int) ($input['sortOrder'] ?? $input['sort_order'] ?? 0),
            'is_active' => (bool) ($input['isActive'] ?? $input['is_active'] ?? true),
        ];
        if ($withCompany) {
            $data['company_id'] = $input['companyId'] ?? $input['company_id'] ?? $companyId;
        }

        return $data;
    }
}
