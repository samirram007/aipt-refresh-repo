<?php

namespace App\Modules\TransactionModules\v1\Payroll\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Modules\TransactionModules\v1\Payroll\Facades\PayrollCalculatorFacade;
use App\Modules\TransactionModules\v1\Payroll\Facades\PayrollRepositoryFacade;
use App\Modules\TransactionModules\v1\Payroll\Facades\PayrollRunFacade;
use App\Services\AuditLogger;
use App\Support\AuditContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use RuntimeException;

class PayrollController extends Controller
{
    public function process(Request $request): JsonResponse
    {
        $data = $this->validated($request, [
            'payPeriod' => ['required', 'string', 'regex:/^\d{4}-\d{2}$/'],
            'companyId' => ['sometimes', 'nullable', 'string'],
        ]);

        try {
            $run = PayrollCalculatorFacade::process($data, $this->ctx($request));
        } catch (RuntimeException $e) {
            return $this->error($e->getMessage());
        }

        return $this->ok($run, 'Payroll run processed.', 201);
    }

    public function runs(Request $request): JsonResponse
    {
        return $this->ok(PayrollRepositoryFacade::runs($request->only(['payPeriod', 'status', 'companyId'])));
    }

    public function showRun(string $id): JsonResponse
    {
        return $this->ok(PayrollRepositoryFacade::findRun($id));
    }

    public function runPayslips(string $id): JsonResponse
    {
        return $this->ok(PayrollRepositoryFacade::runPayslips($id));
    }

    public function payslips(Request $request): JsonResponse
    {
        return $this->ok(PayrollRepositoryFacade::payslips($request->only(['runId', 'employeeId', 'payPeriod'])));
    }

    public function showPayslip(string $id): JsonResponse
    {
        return $this->ok(PayrollRepositoryFacade::findPayslip($id));
    }

    public function adjustPayslip(Request $request, string $id): JsonResponse
    {
        $data = $this->validated($request, [
            'reason' => ['required', 'string', 'min:5'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.payHeadId' => ['required', 'uuid', 'exists:pay_heads,id'],
            'items.*.amount' => ['required', 'numeric', 'min:0'],
        ]);

        try {
            $payslip = PayrollRunFacade::adjustPayslip((string) $id, $data['items'], (string) $data['reason'], $this->ctx($request));
        } catch (RuntimeException $e) {
            return $this->error($e->getMessage());
        }

        return $this->ok($payslip, 'Payslip adjusted.');
    }

    public function approveRun(Request $request, string $id): JsonResponse
    {
        try {
            $run = PayrollRunFacade::approveRun((string) $id, $this->ctx($request));
        } catch (RuntimeException $e) {
            return $this->error($e->getMessage());
        }

        return $this->ok($run, 'Payroll run approved.');
    }

    public function finalizeRun(Request $request, string $id): JsonResponse
    {
        try {
            $run = PayrollRunFacade::finalizeRun((string) $id, $this->ctx($request));
        } catch (RuntimeException $e) {
            return $this->error($e->getMessage());
        }

        return $this->ok($run, 'Payroll run finalized.');
    }

    public function disburseRun(Request $request, string $id): JsonResponse
    {
        $data = $this->validated($request, [
            'bankLedgerId' => ['required', 'uuid', 'exists:account_ledgers,id'],
            'paymentDate' => ['sometimes', 'nullable', 'date'],
        ]);

        try {
            $result = PayrollRunFacade::disburseRun((string) $id, $data, $this->ctx($request));
        } catch (RuntimeException $e) {
            return $this->error($e->getMessage());
        }

        return $this->ok(['run' => $result['run'], 'voucher' => $result['voucher'], 'neftCsv' => $result['neft_csv']], 'Payroll disbursed.');
    }

    public function voidRun(Request $request, string $id): JsonResponse
    {
        $data = $this->validated($request, [
            'reason' => ['required', 'string', 'min:5'],
        ]);

        try {
            $run = PayrollRunFacade::voidRun((string) $id, (string) $data['reason'], $this->ctx($request));
        } catch (RuntimeException $e) {
            return $this->error($e->getMessage());
        }

        return $this->ok($run, 'Payroll run voided.');
    }

    public function attendanceSummaries(Request $request): JsonResponse
    {
        return $this->ok(PayrollRepositoryFacade::attendanceSummaries($request->only(['payPeriod', 'employeeId'])));
    }

    public function updateAttendance(Request $request): JsonResponse
    {
        $data = $this->validated($request, [
            'employeeId' => ['required', 'uuid', 'exists:employees,id'],
            'payPeriod' => ['required', 'string', 'regex:/^\d{4}-\d{2}$/'],
            'companyId' => ['sometimes', 'nullable', 'string'],
            'calendarDays' => ['sometimes', 'numeric', 'min:0'],
            'paidDays' => ['sometimes', 'numeric', 'min:0'],
            'lopDays' => ['sometimes', 'numeric', 'min:0'],
            'overtimeHours' => ['sometimes', 'numeric', 'min:0'],
            'reason' => ['sometimes', 'nullable', 'string'],
        ]);

        try {
            $summary = PayrollRunFacade::updateAttendance($data, (string) ($data['reason'] ?? ''), $this->ctx($request));
        } catch (RuntimeException $e) {
            return $this->error($e->getMessage());
        }

        return $this->ok($summary, 'Attendance updated.');
    }

    public function salaryStructures(Request $request): JsonResponse
    {
        return $this->ok(PayrollRepositoryFacade::salaryStructures($request->only(['employeeId'])));
    }

    public function storeSalaryStructure(Request $request, string $id): JsonResponse
    {
        $data = $this->validated($request, [
            'reason' => ['required', 'string', 'min:5'],
            'effectiveFrom' => ['required', 'date'],
            'ctcMonthly' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'remarks' => ['sometimes', 'nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.payHeadId' => ['required', 'uuid', 'exists:pay_heads,id'],
            'items.*.amountOrRate' => ['required', 'numeric', 'min:0'],
            'items.*.overrideFormula' => ['sometimes', 'nullable', 'string'],
        ]);

        try {
            $structure = PayrollRunFacade::storeSalaryStructure((string) $id, $data, (string) $data['reason'], $this->ctx($request));
        } catch (RuntimeException $e) {
            return $this->error($e->getMessage());
        }

        return $this->ok($structure, 'Salary structure saved.', 201);
    }

    public function auditLogs(Request $request): JsonResponse
    {
        return $this->ok(PayrollRepositoryFacade::auditLogs($request->only(['payPeriod', 'employeeId', 'entityType'])));
    }

    public function departments(): JsonResponse
    {
        return $this->ok(PayrollRepositoryFacade::departments());
    }

    public function storeDepartment(Request $request): JsonResponse
    {
        $companyId = $this->companyId($request);
        $data = $this->validated($request, [
            'name' => ['required', 'string', 'max:255', Rule::unique('departments', 'name')->where('company_id', $companyId)],
            'costCenterId' => ['sometimes', 'nullable', 'uuid', 'exists:cost_centers,id'],
            'companyId' => ['sometimes', 'nullable', 'string'],
        ]);

        $record = PayrollRepositoryFacade::createDepartment($companyId, $data);
        $this->auditMaster($request, 'DEPARTMENT', $record->id, 'CREATE', null, $record->toArray());

        return $this->ok($record, 'Department created.', 201);
    }

    public function updateDepartment(Request $request, string $id): JsonResponse
    {
        $record = PayrollRepositoryFacade::findDepartment($id);
        $data = $this->validated($request, [
            'name' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('departments', 'name')->where('company_id', $record->company_id)->ignore($record->id)],
            'costCenterId' => ['sometimes', 'nullable', 'uuid', 'exists:cost_centers,id'],
        ]);

        $before = $record->toArray();
        $updated = PayrollRepositoryFacade::updateDepartment($id, $data);
        $this->auditMaster($request, 'DEPARTMENT', $record->id, 'UPDATE', $before, $updated->toArray());

        return $this->ok($updated, 'Department updated.');
    }

    public function destroyDepartment(Request $request, string $id): JsonResponse
    {
        if (PayrollRepositoryFacade::departmentInUse($id)) {
            return $this->error('Department is assigned to employees and cannot be deleted.');
        }
        $record = PayrollRepositoryFacade::findDepartment($id);
        $before = $record->toArray();
        PayrollRepositoryFacade::deleteDepartment($id);
        $this->auditMaster($request, 'DEPARTMENT', $id, 'DELETE', $before, null);

        return $this->ok(null, 'Department deleted.');
    }

    public function designations(): JsonResponse
    {
        return $this->ok(PayrollRepositoryFacade::designations());
    }

    public function storeDesignation(Request $request): JsonResponse
    {
        $companyId = $this->companyId($request);
        $data = $this->validated($request, [
            'name' => ['required', 'string', 'max:255', Rule::unique('designations', 'name')->where('company_id', $companyId)],
            'companyId' => ['sometimes', 'nullable', 'string'],
        ]);

        $record = PayrollRepositoryFacade::createDesignation($companyId, $data);
        $this->auditMaster($request, 'DESIGNATION', $record->id, 'CREATE', null, $record->toArray());

        return $this->ok($record, 'Designation created.', 201);
    }

    public function updateDesignation(Request $request, string $id): JsonResponse
    {
        $record = PayrollRepositoryFacade::findDesignation($id);
        $data = $this->validated($request, [
            'name' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('designations', 'name')->where('company_id', $record->company_id)->ignore($record->id)],
        ]);

        $before = $record->toArray();
        $updated = PayrollRepositoryFacade::updateDesignation($id, $data);
        $this->auditMaster($request, 'DESIGNATION', $record->id, 'UPDATE', $before, $updated->toArray());

        return $this->ok($updated, 'Designation updated.');
    }

    public function destroyDesignation(Request $request, string $id): JsonResponse
    {
        if (PayrollRepositoryFacade::designationInUse($id)) {
            return $this->error('Designation is assigned to employees and cannot be deleted.');
        }
        $record = PayrollRepositoryFacade::findDesignation($id);
        $before = $record->toArray();
        PayrollRepositoryFacade::deleteDesignation($id);
        $this->auditMaster($request, 'DESIGNATION', $id, 'DELETE', $before, null);

        return $this->ok(null, 'Designation deleted.');
    }

    public function employees(Request $request): JsonResponse
    {
        return $this->ok(PayrollRepositoryFacade::employees($request->only(['status', 'departmentId'])));
    }

    public function storeEmployee(Request $request): JsonResponse
    {
        $companyId = $this->companyId($request);
        $rules = $this->employeeRules($companyId);
        $rules['employeeCode'] = ['required', 'string', 'max:50', Rule::unique('employees', 'employee_code')->where('company_id', $companyId)];
        $data = $this->validated($request, $rules);

        $record = PayrollRepositoryFacade::createEmployee($companyId, $data);
        $this->auditMaster($request, 'EMPLOYEE', $record->id, 'CREATE', null, $record->toArray());

        return $this->ok($record, 'Employee created.', 201);
    }

    public function updateEmployee(Request $request, string $id): JsonResponse
    {
        $record = PayrollRepositoryFacade::findEmployee($id);
        $rules = $this->employeeRules($record->company_id);
        $rules['employeeCode'] = ['sometimes', 'required', 'string', 'max:50', Rule::unique('employees', 'employee_code')->where('company_id', $record->company_id)->ignore($record->id)];
        $data = $this->validated($request, $rules);

        $before = $record->toArray();
        $updated = PayrollRepositoryFacade::updateEmployee($id, $data);
        $this->auditMaster($request, 'EMPLOYEE', $record->id, 'UPDATE', $before, $updated->toArray());

        return $this->ok($updated, 'Employee updated.');
    }

    public function destroyEmployee(Request $request, string $id): JsonResponse
    {
        if (PayrollRepositoryFacade::employeeHasHistory($id)) {
            return $this->error('Employee has payroll history and cannot be deleted. Set the status to EXITED instead.');
        }
        $record = PayrollRepositoryFacade::findEmployee($id);
        $before = $record->toArray();
        PayrollRepositoryFacade::deleteEmployee($id);
        $this->auditMaster($request, 'EMPLOYEE', $id, 'DELETE', $before, null);

        return $this->ok(null, 'Employee deleted.');
    }

    public function payHeads(): JsonResponse
    {
        return $this->ok(PayrollRepositoryFacade::payHeads());
    }

    public function storePayHead(Request $request): JsonResponse
    {
        $companyId = $this->companyId($request);
        $rules = $this->payHeadRules($companyId);
        $rules['name'] = ['required', 'string', 'max:255'];
        $rules['code'] = ['required', 'string', 'max:50', Rule::unique('pay_heads', 'code')->where('company_id', $companyId)];
        $data = $this->validated($request, $rules);

        $record = PayrollRepositoryFacade::createPayHead($companyId, $data);
        $this->auditMaster($request, 'PAY_HEAD', $record->id, 'CREATE', null, $record->toArray());

        return $this->ok($record, 'Pay head created.', 201);
    }

    public function updatePayHead(Request $request, string $id): JsonResponse
    {
        $record = PayrollRepositoryFacade::findPayHead($id);
        $rules = $this->payHeadRules($record->company_id);
        $rules['name'] = ['sometimes', 'required', 'string', 'max:255'];
        $rules['code'] = ['sometimes', 'required', 'string', 'max:50', Rule::unique('pay_heads', 'code')->where('company_id', $record->company_id)->ignore($record->id)];
        $data = $this->validated($request, $rules);

        $before = $record->toArray();
        $updated = PayrollRepositoryFacade::updatePayHead($id, $data);
        $this->auditMaster($request, 'PAY_HEAD', $record->id, 'UPDATE', $before, $updated->toArray());

        return $this->ok($updated, 'Pay head updated.');
    }

    public function destroyPayHead(Request $request, string $id): JsonResponse
    {
        if (PayrollRepositoryFacade::payHeadInUse($id)) {
            return $this->error('Pay head is in use and cannot be deleted. Deactivate it instead.');
        }
        $record = PayrollRepositoryFacade::findPayHead($id);
        $before = $record->toArray();
        PayrollRepositoryFacade::deletePayHead($id);
        $this->auditMaster($request, 'PAY_HEAD', $id, 'DELETE', $before, null);

        return $this->ok(null, 'Pay head deleted.');
    }

    public function attendanceTypes(): JsonResponse
    {
        return $this->ok(PayrollRepositoryFacade::attendanceTypes());
    }

    public function storeAttendanceType(Request $request): JsonResponse
    {
        $companyId = $this->companyId($request);
        $data = $this->validated($request, [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', Rule::unique('attendance_types', 'code')->where('company_id', $companyId)],
            'attendanceCategory' => ['sometimes', 'string', 'max:50'],
            'unit' => ['sometimes', 'string', 'max:20'],
            'payMultiplier' => ['sometimes', 'numeric', 'min:0'],
            'companyId' => ['sometimes', 'nullable', 'string'],
        ]);

        $record = PayrollRepositoryFacade::createAttendanceType($companyId, $data);
        $this->auditMaster($request, 'ATTENDANCE_TYPE', $record->id, 'CREATE', null, $record->toArray());

        return $this->ok($record, 'Attendance type created.', 201);
    }

    public function updateAttendanceType(Request $request, string $id): JsonResponse
    {
        $record = PayrollRepositoryFacade::findAttendanceType($id);
        $data = $this->validated($request, [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'code' => ['sometimes', 'required', 'string', 'max:50', Rule::unique('attendance_types', 'code')->where('company_id', $record->company_id)->ignore($record->id)],
            'attendanceCategory' => ['sometimes', 'string', 'max:50'],
            'unit' => ['sometimes', 'string', 'max:20'],
            'payMultiplier' => ['sometimes', 'numeric', 'min:0'],
        ]);

        $before = $record->toArray();
        $updated = PayrollRepositoryFacade::updateAttendanceType($id, $data);
        $this->auditMaster($request, 'ATTENDANCE_TYPE', $record->id, 'UPDATE', $before, $updated->toArray());

        return $this->ok($updated, 'Attendance type updated.');
    }

    public function destroyAttendanceType(Request $request, string $id): JsonResponse
    {
        $record = PayrollRepositoryFacade::findAttendanceType($id);
        $before = $record->toArray();
        PayrollRepositoryFacade::deleteAttendanceType($id);
        $this->auditMaster($request, 'ATTENDANCE_TYPE', $id, 'DELETE', $before, null);

        return $this->ok(null, 'Attendance type deleted.');
    }

    public function statutorySlabs(Request $request): JsonResponse
    {
        return $this->ok(PayrollRepositoryFacade::statutorySlabs($request->only(['taxType', 'stateName'])));
    }

    public function storeStatutorySlab(Request $request): JsonResponse
    {
        $companyId = $this->companyId($request);
        $data = $this->validated($request, $this->slabRules($companyId));

        $record = PayrollRepositoryFacade::createStatutorySlab($companyId, $data);
        $this->auditMaster($request, 'STATUTORY_SLAB', $record->id, 'CREATE', null, $record->toArray());

        return $this->ok($record, 'Statutory slab created.', 201);
    }

    public function updateStatutorySlab(Request $request, string $id): JsonResponse
    {
        $record = PayrollRepositoryFacade::findStatutorySlab($id);
        $data = $this->validated($request, $this->slabRules($record->company_id, true));

        $before = $record->toArray();
        $updated = PayrollRepositoryFacade::updateStatutorySlab($id, $data);
        $this->auditMaster($request, 'STATUTORY_SLAB', $record->id, 'UPDATE', $before, $updated->toArray());

        return $this->ok($updated, 'Statutory slab updated.');
    }

    public function destroyStatutorySlab(Request $request, string $id): JsonResponse
    {
        $record = PayrollRepositoryFacade::findStatutorySlab($id);
        $before = $record->toArray();
        PayrollRepositoryFacade::deleteStatutorySlab($id);
        $this->auditMaster($request, 'STATUTORY_SLAB', $id, 'DELETE', $before, null);

        return $this->ok(null, 'Statutory slab deleted.');
    }

    public function employeeLoans(Request $request): JsonResponse
    {
        return $this->ok(PayrollRepositoryFacade::employeeLoans($request->only(['employeeId', 'status'])));
    }

    public function storeEmployeeLoan(Request $request): JsonResponse
    {
        $companyId = $this->companyId($request);
        $data = $this->validated($request, [
            'employeeId' => ['required', 'uuid', 'exists:employees,id'],
            'loanLedgerId' => ['sometimes', 'nullable', 'uuid', 'exists:account_ledgers,id'],
            'principalAmount' => ['required', 'numeric', 'min:0.01'],
            'emiAmount' => ['required', 'numeric', 'min:0'],
            'balanceAmount' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'startPeriod' => ['required', 'string', 'regex:/^\d{4}-\d{2}$/'],
            'companyId' => ['sometimes', 'nullable', 'string'],
        ]);

        $principal = (float) $data['principalAmount'];
        $balance = isset($data['balanceAmount']) ? (float) $data['balanceAmount'] : $principal;
        if ($balance > $principal) {
            return $this->error('Balance amount cannot exceed the principal amount.');
        }

        $record = PayrollRepositoryFacade::createEmployeeLoan($companyId, $data);
        $this->auditMaster($request, 'LOAN', $record->id, 'CREATE', null, $record->toArray());

        return $this->ok($record, 'Employee loan created.', 201);
    }

    public function updateEmployeeLoan(Request $request, string $id): JsonResponse
    {
        $record = PayrollRepositoryFacade::findEmployeeLoan($id);
        $data = $this->validated($request, [
            'loanLedgerId' => ['sometimes', 'nullable', 'uuid', 'exists:account_ledgers,id'],
            'emiAmount' => ['sometimes', 'numeric', 'min:0'],
            'balanceAmount' => ['sometimes', 'numeric', 'min:0'],
            'status' => ['sometimes', 'in:ACTIVE,CLOSED'],
        ]);

        if (array_key_exists('balanceAmount', $data) && (float) $data['balanceAmount'] > (float) $record->principal_amount) {
            return $this->error('Balance amount cannot exceed the principal amount.');
        }

        $before = $record->toArray();
        $updated = PayrollRepositoryFacade::updateEmployeeLoan($id, $data);
        $this->auditMaster($request, 'LOAN', $record->id, 'UPDATE', $before, $updated->toArray());

        return $this->ok($updated, 'Employee loan updated.');
    }

    public function destroyEmployeeLoan(Request $request, string $id): JsonResponse
    {
        $record = PayrollRepositoryFacade::findEmployeeLoan($id);
        $before = $record->toArray();
        PayrollRepositoryFacade::deleteEmployeeLoan($id);
        $this->auditMaster($request, 'LOAN', $id, 'DELETE', $before, null);

        return $this->ok(null, 'Employee loan deleted.');
    }

    private function validated(Request $request, array $rules): array
    {
        $aliases = [
            'company_id' => 'companyId',
            'cost_center_id' => 'costCenterId',
            'employee_code' => 'employeeCode',
            'user_id' => 'userId',
            'account_ledger_id' => 'accountLedgerId',
            'department_id' => 'departmentId',
            'designation_id' => 'designationId',
            'first_name' => 'firstName',
            'last_name' => 'lastName',
            'date_of_joining' => 'dateOfJoining',
            'date_of_exit' => 'dateOfExit',
            'work_state' => 'workState',
            'pf_number' => 'pfNumber',
            'esi_number' => 'esiNumber',
            'bank_account_no' => 'bankAccountNo',
            'ifsc_code' => 'ifscCode',
            'bank_name' => 'bankName',
            'is_pf_applicable' => 'isPfApplicable',
            'is_esi_applicable' => 'isEsiApplicable',
            'is_pt_applicable' => 'isPtApplicable',
            'tax_regime' => 'taxRegime',
            'pay_head_type' => 'payHeadType',
            'calculation_type' => 'calculationType',
            'formula_expression' => 'formulaExpression',
            'is_pf_wage' => 'isPfWage',
            'is_esi_wage' => 'isEsiWage',
            'is_pt_wage' => 'isPtWage',
            'is_taxable' => 'isTaxable',
            'debit_ledger_id' => 'debitLedgerId',
            'credit_ledger_id' => 'creditLedgerId',
            'sort_order' => 'sortOrder',
            'is_active' => 'isActive',
            'attendance_category' => 'attendanceCategory',
            'pay_multiplier' => 'payMultiplier',
            'tax_type' => 'taxType',
            'state_name' => 'stateName',
            'effective_from' => 'effectiveFrom',
            'min_amount' => 'minAmount',
            'max_amount' => 'maxAmount',
            'tax_rate_percent' => 'taxRatePercent',
            'flat_tax_amount' => 'flatTaxAmount',
            'wage_ceiling' => 'wageCeiling',
            'principal_amount' => 'principalAmount',
            'emi_amount' => 'emiAmount',
            'balance_amount' => 'balanceAmount',
            'start_period' => 'startPeriod',
            'loan_ledger_id' => 'loanLedgerId',
            'employee_id' => 'employeeId',
            'pay_period' => 'payPeriod',
            'bank_ledger_id' => 'bankLedgerId',
            'payment_date' => 'paymentDate',
            'calendar_days' => 'calendarDays',
            'paid_days' => 'paidDays',
            'lop_days' => 'lopDays',
            'overtime_hours' => 'overtimeHours',
            'ctc_monthly' => 'ctcMonthly',
            'pay_head_id' => 'payHeadId',
            'amount_or_rate' => 'amountOrRate',
            'override_formula' => 'overrideFormula',
            'computed_amount' => 'amount',
            'computedAmount' => 'amount',
        ];

        $payload = $request->all();
        foreach ($aliases as $snake => $camel) {
            if (! array_key_exists($camel, $payload) && array_key_exists($snake, $payload)) {
                $payload[$camel] = $payload[$snake];
            }
        }
        if (isset($payload['items']) && is_array($payload['items'])) {
            foreach ($payload['items'] as $key => $item) {
                if (! is_array($item)) {
                    continue;
                }
                if (! array_key_exists('payHeadId', $item) && array_key_exists('pay_head_id', $item)) {
                    $payload['items'][$key]['payHeadId'] = $item['pay_head_id'];
                }
                if (! array_key_exists('amount', $item)) {
                    $payload['items'][$key]['amount'] = $item['computedAmount'] ?? $item['computed_amount'] ?? null;
                }
            }
        }
        $request->merge($payload);

        return $request->validate($rules);
    }

    private function employeeRules(?string $companyId): array
    {
        return [
            'companyId' => ['sometimes', 'nullable', 'string'],
            'userId' => ['sometimes', 'nullable', 'uuid'],
            'accountLedgerId' => ['sometimes', 'nullable', 'uuid', 'exists:account_ledgers,id'],
            'departmentId' => ['sometimes', 'nullable', 'uuid', 'exists:departments,id'],
            'designationId' => ['sometimes', 'nullable', 'uuid', 'exists:designations,id'],
            'firstName' => ['required', 'string', 'max:255'],
            'lastName' => ['sometimes', 'nullable', 'string', 'max:255'],
            'dateOfJoining' => ['sometimes', 'nullable', 'date'],
            'dateOfExit' => ['sometimes', 'nullable', 'date', 'after_or_equal:dateOfJoining'],
            'workState' => ['sometimes', 'nullable', 'string', 'max:255'],
            'pan' => ['sometimes', 'nullable', 'string', 'max:20'],
            'uan' => ['sometimes', 'nullable', 'string', 'max:30'],
            'pfNumber' => ['sometimes', 'nullable', 'string', 'max:50'],
            'esiNumber' => ['sometimes', 'nullable', 'string', 'max:50'],
            'bankAccountNo' => ['sometimes', 'nullable', 'string', 'max:50'],
            'ifscCode' => ['sometimes', 'nullable', 'string', 'max:20'],
            'bankName' => ['sometimes', 'nullable', 'string', 'max:255'],
            'isPfApplicable' => ['sometimes', 'boolean'],
            'isEsiApplicable' => ['sometimes', 'boolean'],
            'isPtApplicable' => ['sometimes', 'boolean'],
            'taxRegime' => ['sometimes', 'in:NEW,OLD'],
            'status' => ['sometimes', 'in:ACTIVE,INACTIVE,ON_NOTICE,EXITED'],
        ];
    }

    private function payHeadRules(?string $companyId): array
    {
        return [
            'companyId' => ['sometimes', 'nullable', 'string'],
            'payHeadType' => ['sometimes', 'in:EARNING,DEDUCTION,EMPLOYER_CONTRIBUTION,REIMBURSEMENT'],
            'calculationType' => ['sometimes', 'in:FLAT_RATE,AS_COMPUTED_VALUE,ON_ATTENDANCE,ON_PRODUCTION,USER_DEFINED,ON_OVERTIME'],
            'formulaExpression' => ['sometimes', 'nullable', 'string'],
            'isPfWage' => ['sometimes', 'boolean'],
            'isEsiWage' => ['sometimes', 'boolean'],
            'isPtWage' => ['sometimes', 'boolean'],
            'isTaxable' => ['sometimes', 'boolean'],
            'debitLedgerId' => ['sometimes', 'nullable', 'uuid', 'exists:account_ledgers,id'],
            'creditLedgerId' => ['sometimes', 'nullable', 'uuid', 'exists:account_ledgers,id'],
            'sortOrder' => ['sometimes', 'integer', 'min:0'],
            'isActive' => ['sometimes', 'boolean'],
        ];
    }

    private function slabRules(?string $companyId, bool $partial = false): array
    {
        return [
            'companyId' => ['sometimes', 'nullable', 'string'],
            'taxType' => [$partial ? 'sometimes' : 'required', 'string', 'max:50'],
            'stateName' => ['sometimes', 'nullable', 'string', 'max:100'],
            'effectiveFrom' => ['sometimes', 'nullable', 'date'],
            'minAmount' => ['sometimes', 'numeric', 'min:0'],
            'maxAmount' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'taxRatePercent' => ['sometimes', 'numeric', 'min:0', 'max:100'],
            'flatTaxAmount' => ['sometimes', 'numeric', 'min:0'],
            'wageCeiling' => ['sometimes', 'nullable', 'numeric', 'min:0'],
        ];
    }

    private function companyId(Request $request): ?string
    {
        return $request->input('companyId') ?? $request->input('company_id') ?? $this->ctx($request)->companyId;
    }

    private function ctx(Request $request): AuditContext
    {
        return $request->attributes->get('audit_context') ?? AuditContext::fromRequest($request);
    }

    private function auditMaster(Request $request, string $type, string $id, string $action, ?array $old, ?array $new): void
    {
        AuditLogger::log('PAYROLL', $type, $id, $action, $this->ctx($request), null, $old, $new);
    }

    private function ok(mixed $data, string $message = 'OK', int $code = 200): JsonResponse
    {
        return response()->json(['status' => true, 'code' => $code, 'message' => $message, 'data' => $data], $code);
    }

    private function error(string $message): JsonResponse
    {
        return response()->json(['status' => false, 'code' => 422, 'message' => $message], 422);
    }
}
