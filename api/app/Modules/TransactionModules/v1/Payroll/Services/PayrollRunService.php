<?php

namespace App\Modules\TransactionModules\v1\Payroll\Services;

use App\Modules\BaseModules\v1\AccountLedger\Models\AccountLedger;
use App\Modules\TransactionModules\v1\Payroll\Contracts\PayrollServiceInterface;
use App\Modules\TransactionModules\v1\Payroll\Models\Employee;
use App\Modules\TransactionModules\v1\Payroll\Models\EmployeeLoan;
use App\Modules\TransactionModules\v1\Payroll\Models\EmployeeSalaryStructure;
use App\Modules\TransactionModules\v1\Payroll\Models\EmployeeSalaryStructureItem;
use App\Modules\TransactionModules\v1\Payroll\Models\MonthlyAttendanceSummary;
use App\Modules\TransactionModules\v1\Payroll\Models\PayHead;
use App\Modules\TransactionModules\v1\Payroll\Models\PayrollRun;
use App\Modules\TransactionModules\v1\Payroll\Models\Payslip;
use App\Modules\TransactionModules\v1\Payroll\Models\PayslipItem;
use App\Modules\TransactionModules\v1\Voucher\Contracts\VoucherServiceInterface;
use App\Services\AuditLogger;
use App\Services\VoucherProvisioningService;
use App\Support\AuditContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class PayrollRunService implements PayrollServiceInterface
{
    public function __construct(
        private VoucherServiceInterface $voucherService,
        private VoucherProvisioningService $voucherProvisioning,
    ) {}

    public function adjustPayslip(string $payslipId, array $items, string $reason, AuditContext $ctx): Payslip
    {
        $this->assertReason($reason);
        $payslip = Payslip::query()->findOrFail($payslipId);
        $run = PayrollRun::query()->findOrFail($payslip->payroll_run_id);

        if ($run->status !== 'DRAFT') {
            throw new RuntimeException('Only DRAFT payroll runs can be adjusted.');
        }

        return DB::transaction(function () use ($payslip, $run, $items, $reason, $ctx) {
            $before = $payslip->load('items')->toArray();
            $runBefore = $run->toArray();

            foreach ($items as $item) {
                $payHeadId = $item['payHeadId'] ?? $item['pay_head_id'] ?? null;
                if (! $payHeadId) {
                    throw new RuntimeException('payHeadId is required for each adjustment item.');
                }
                $payHead = PayHead::query()->findOrFail($payHeadId);
                if ($payHead->company_id && $run->company_id && (string) $payHead->company_id !== (string) $run->company_id) {
                    throw new RuntimeException('Pay head does not belong to this company.');
                }
                $amount = (float) ($item['amount'] ?? $item['computedAmount'] ?? $item['computed_amount'] ?? 0);
                if ($amount < 0) {
                    throw new RuntimeException('Adjustment amount cannot be negative.');
                }

                $existing = PayslipItem::query()
                    ->where('payslip_id', $payslip->id)
                    ->where('pay_head_id', $payHeadId)
                    ->first();

                if ($existing) {
                    $existing->computed_amount = round($amount, 2);
                    $existing->save();
                } else {
                    PayslipItem::query()->create([
                        'payslip_id' => $payslip->id,
                        'pay_head_id' => $payHead->id,
                        'pay_head_type' => $payHead->pay_head_type,
                        'computed_amount' => round($amount, 2),
                    ]);
                }
            }

            $this->recalculatePayslip($payslip);
            $this->recalculateRun($run);

            AuditLogger::log(
                'PAYROLL',
                'PAYSLIP_ADJUSTMENT',
                $payslip->id,
                'MANUAL_OVERRIDE',
                $ctx,
                $reason,
                $before,
                $payslip->fresh('items')->toArray(),
                $run->pay_period,
                $payslip->employee_id,
                $run->pay_period,
            );

            return $payslip->fresh('items');
        });
    }

    public function updateAttendance(array $data, string $reason, AuditContext $ctx): MonthlyAttendanceSummary
    {
        $employeeId = $data['employeeId'] ?? $data['employee_id'] ?? null;
        $payPeriod = $data['payPeriod'] ?? $data['pay_period'] ?? null;
        if (! $employeeId || ! $payPeriod) {
            throw new RuntimeException('employeeId and payPeriod are required.');
        }

        $companyId = $data['companyId'] ?? $data['company_id'] ?? $ctx->companyId;
        $summary = MonthlyAttendanceSummary::query()
            ->where('employee_id', $employeeId)
            ->where('pay_period', $payPeriod)
            ->first();

        if ($summary?->is_locked) {
            $this->assertReason($reason);
        }

        $before = $summary?->toArray();
        if (! $summary) {
            $summary = new MonthlyAttendanceSummary;
            $summary->company_id = $companyId;
            $summary->employee_id = $employeeId;
            $summary->pay_period = $payPeriod;
        }

        foreach (['calendar_days', 'paid_days', 'lop_days', 'overtime_hours'] as $field) {
            $camel = Str::camel($field);
            $value = null;
            if (array_key_exists($field, $data)) {
                $value = (float) $data[$field];
            } elseif (array_key_exists($camel, $data)) {
                $value = (float) $data[$camel];
            }
            if ($value !== null) {
                if ($value < 0) {
                    throw new RuntimeException('Attendance values cannot be negative.');
                }
                $summary->{$field} = $value;
            }
        }
        $summary->save();

        AuditLogger::log(
            'PAYROLL',
            'ATTENDANCE',
            $summary->id,
            'UPDATE',
            $ctx,
            $reason ?: null,
            $before,
            $summary->fresh()->toArray(),
            $payPeriod,
            $employeeId,
            $payPeriod,
        );

        return $summary->fresh();
    }

    public function storeSalaryStructure(string $employeeId, array $data, string $reason, AuditContext $ctx): EmployeeSalaryStructure
    {
        $this->assertReason($reason);
        $employee = Employee::query()->findOrFail($employeeId);
        $effectiveFrom = $data['effectiveFrom'] ?? $data['effective_from'] ?? null;
        if (! $effectiveFrom || ! strtotime((string) $effectiveFrom)) {
            throw new RuntimeException('A valid effectiveFrom date is required.');
        }

        $items = $data['items'] ?? [];
        if (! is_array($items) || count($items) === 0) {
            throw new RuntimeException('At least one salary structure item is required.');
        }

        $seen = [];
        $prepared = [];
        foreach ($items as $item) {
            $payHeadId = $item['payHeadId'] ?? $item['pay_head_id'] ?? null;
            if (! $payHeadId) {
                throw new RuntimeException('payHeadId is required for each salary structure item.');
            }
            if (isset($seen[$payHeadId])) {
                throw new RuntimeException('Duplicate pay head in salary structure.');
            }
            $seen[$payHeadId] = true;

            $payHead = PayHead::query()->findOrFail($payHeadId);
            if ($payHead->company_id && $employee->company_id && (string) $payHead->company_id !== (string) $employee->company_id) {
                throw new RuntimeException('Pay head does not belong to the employee company.');
            }

            $amount = (float) ($item['amountOrRate'] ?? $item['amount_or_rate'] ?? 0);
            if ($amount < 0) {
                throw new RuntimeException('Salary structure amounts cannot be negative.');
            }

            $prepared[] = [
                'pay_head_id' => $payHeadId,
                'amount_or_rate' => $amount,
                'override_formula' => $item['overrideFormula'] ?? $item['override_formula'] ?? null,
            ];
        }

        return DB::transaction(function () use ($employee, $data, $effectiveFrom, $reason, $ctx, $prepared) {
            $exists = EmployeeSalaryStructure::query()
                ->where('employee_id', $employee->id)
                ->whereDate('effective_from', $effectiveFrom)
                ->exists();
            if ($exists) {
                throw new RuntimeException('A salary structure already exists for this effective date.');
            }

            $structure = EmployeeSalaryStructure::query()->create([
                'employee_id' => $employee->id,
                'effective_from' => $effectiveFrom,
                'ctc_monthly' => (float) ($data['ctcMonthly'] ?? $data['ctc_monthly'] ?? 0),
                'remarks' => $data['remarks'] ?? $reason,
            ]);

            foreach ($prepared as $item) {
                EmployeeSalaryStructureItem::query()->create([
                    'structure_id' => $structure->id,
                    'pay_head_id' => $item['pay_head_id'],
                    'amount_or_rate' => $item['amount_or_rate'],
                    'override_formula' => $item['override_formula'],
                ]);
            }

            AuditLogger::log(
                'PAYROLL',
                'SALARY_STRUCTURE',
                $structure->id,
                'CREATE',
                $ctx,
                $reason,
                null,
                $structure->load('items')->toArray(),
                $effectiveFrom,
                $employee->id,
                null,
            );

            return $structure->load('items');
        });
    }

    public function approveRun(string $runId, AuditContext $ctx, ?bool $requireMakerChecker = null): PayrollRun
    {
        $run = PayrollRun::query()->findOrFail($runId);
        if ($run->status !== 'DRAFT') {
            throw new RuntimeException('Only DRAFT payroll runs can be approved.');
        }

        $enforce = $requireMakerChecker ?? $this->requiresMakerChecker($run->company_id);
        if ($enforce) {
            if ((string) $run->processed_by === (string) $ctx->userId) {
                throw new RuntimeException('Maker-checker violation: the user who processed the run cannot approve it.');
            }

            $adjusted = DB::table('payroll_audit_logs')
                ->where('pay_period', $run->pay_period)
                ->where('action', 'MANUAL_OVERRIDE')
                ->where('performed_by', $ctx->userId)
                ->exists();
            if ($adjusted) {
                throw new RuntimeException('Maker-checker violation: the user who adjusted a payslip cannot approve the run.');
            }
        }

        $before = $run->toArray();
        $run->status = 'APPROVED';
        $run->approved_by = $ctx->userId;
        $run->approved_at = now();
        $run->save();

        AuditLogger::log('PAYROLL', 'PAYROLL_RUN', $run->id, 'APPROVE', $ctx, null, $before, $run->fresh()->toArray(), $run->pay_period, null, $run->pay_period);

        return $run->fresh();
    }

    public function finalizeRun(string $runId, AuditContext $ctx, ?bool $requireMakerChecker = null): PayrollRun
    {
        $run = PayrollRun::query()->findOrFail($runId);
        if (in_array($run->status, ['FINALIZED', 'PAID', 'VOIDED'], true)) {
            throw new RuntimeException('Payroll run is already locked.');
        }
        if ($run->status !== 'APPROVED') {
            throw new RuntimeException('Payroll run must be approved before finalization.');
        }

        $enforce = $requireMakerChecker ?? $this->requiresMakerChecker($run->company_id);
        if ($enforce && (string) $run->finalized_by === (string) $run->processed_by && $run->processed_by === $ctx->userId) {
            throw new RuntimeException('Maker-checker violation: the maker cannot finalize the run.');
        }
        if ($enforce && (string) $run->processed_by === (string) $ctx->userId) {
            throw new RuntimeException('Maker-checker violation: the user who processed the run cannot finalize it.');
        }

        return DB::transaction(function () use ($run, $ctx) {
            $before = $run->toArray();
            $payslips = Payslip::query()->where('payroll_run_id', $run->id)->with('items')->get();
            if ($payslips->isEmpty()) {
                throw new RuntimeException('Payroll run has no payslips.');
            }

            $salaryPayable = $this->resolveLedger(null, 'Salary Payable', 'SAL-PAY');
            $salaryExpense = $this->resolveLedger(null, 'Salary Expense', 'SAL-EXP');
            $employerExpense = $this->resolveLedger(null, 'Employer Contribution Expense', 'EMP-EXP');
            $statutoryPayable = $this->resolveLedger(null, 'Statutory Payable', 'STAT-PAY');

            $entries = [];
            $order = 1;
            $loanReductions = [];

            $heads = PayHead::query()->whereIn('id', $payslips->flatMap(fn ($p) => $p->items->pluck('pay_head_id'))->unique()->values())->get()->keyBy('id');

            foreach ($payslips as $payslip) {
                foreach ($payslip->items as $item) {
                    $amount = round((float) $item->computed_amount, 2);
                    if ($amount <= 0) {
                        continue;
                    }
                    $head = $heads->get($item->pay_head_id);
                    $type = strtoupper((string) ($item->pay_head_type ?: $head?->pay_head_type));

                    if (in_array($type, ['EARNING', 'REIMBURSEMENT'], true)) {
                        $debitLedger = $this->resolveLedger($head?->debit_ledger_id, 'Salary Expense', 'SAL-EXP');
                        $creditLedger = $this->resolveLedger($head?->credit_ledger_id, 'Salary Payable', 'SAL-PAY');
                        $entries[] = $this->entry($debitLedger, $amount, 0, $order++, $head?->name ?? 'Earning');
                        $entries[] = $this->entry($creditLedger, 0, $amount, $order++, $head?->name ?? 'Earning');
                    } elseif ($type === 'DEDUCTION') {
                        $creditLedger = $this->resolveLedger($head?->credit_ledger_id, $head?->name ?? 'Statutory Payable', 'DED-'.substr((string) ($head?->code ?? 'GEN'), 0, 6));
                        $entries[] = $this->entry($salaryPayable, $amount, 0, $order++, $head?->name ?? 'Deduction');
                        $entries[] = $this->entry($creditLedger, 0, $amount, $order++, $head?->name ?? 'Deduction');

                        if (strtoupper((string) ($head?->code ?? '')) === 'LOAN_EMI') {
                            $loanReductions[$payslip->employee_id] = ($loanReductions[$payslip->employee_id] ?? 0) + $amount;
                        }
                    } elseif ($type === 'EMPLOYER_CONTRIBUTION') {
                        $debitLedger = $this->resolveLedger($head?->debit_ledger_id, 'Employer Contribution Expense', 'EMP-EXP');
                        $creditLedger = $this->resolveLedger($head?->credit_ledger_id, $head?->name ?? 'Statutory Payable', 'EMP-PAY');
                        $entries[] = $this->entry($debitLedger, $amount, 0, $order++, $head?->name ?? 'Employer contribution');
                        $entries[] = $this->entry($creditLedger, 0, $amount, $order++, $head?->name ?? 'Employer contribution');
                    }
                }
            }

            if ($entries === []) {
                throw new RuntimeException('No payable entries were generated for this payroll run.');
            }

            $this->voucherProvisioning->ensureCategory('PAYROLL', 'Payroll', 'ACCOUNTING', true, false, 'NONE', 'payroll');
            $type = $this->voucherProvisioning->ensureVoucherType('PAYROLL', $run->company_id);

            $voucher = $this->voucherService->store([
                'voucher_type_id' => $type->id,
                'voucher_date' => $run->period_end_date?->toDateString() ?? now()->toDateString(),
                'company_id' => $run->company_id,
                'module' => 'PAYROLL',
                'remarks' => 'Payroll run '.$run->pay_period,
                'status' => 'active',
                'is_effecting' => true,
                'effects_account' => true,
                'effects_stock' => false,
                'voucher_entries' => $entries,
            ]);

            foreach ($loanReductions as $employeeId => $amount) {
                $remaining = $amount;
                $loans = EmployeeLoan::query()
                    ->where('employee_id', $employeeId)
                    ->where('status', 'ACTIVE')
                    ->orderBy('start_period')
                    ->get();
                foreach ($loans as $loan) {
                    if ($remaining <= 0) {
                        break;
                    }
                    $deduct = min($remaining, (float) $loan->balance_amount);
                    $loan->balance_amount = round((float) $loan->balance_amount - $deduct, 2);
                    if ($loan->balance_amount <= 0) {
                        $loan->status = 'CLOSED';
                    }
                    $loan->save();
                    $remaining -= $deduct;
                }
            }

            $run->status = 'FINALIZED';
            $run->payroll_voucher_id = $voucher->id;
            $run->finalized_by = $ctx->userId;
            $run->finalized_at = now();
            $run->save();

            AuditLogger::log('PAYROLL', 'PAYROLL_RUN', $run->id, 'FINALIZE', $ctx, null, $before, $run->fresh()->toArray(), $run->pay_period, null, $run->pay_period);

            return $run->fresh(['payslips.items']);
        });
    }

    public function disburseRun(string $runId, array $data, AuditContext $ctx): array
    {
        $run = PayrollRun::query()->findOrFail($runId);
        if ($run->status !== 'FINALIZED') {
            throw new RuntimeException('Only FINALIZED payroll runs can be disbursed.');
        }

        $bankLedgerId = $data['bankLedgerId'] ?? $data['bank_ledger_id'] ?? null;
        if (! $bankLedgerId) {
            throw new RuntimeException('bankLedgerId is required.');
        }
        AccountLedger::query()->findOrFail($bankLedgerId);

        return DB::transaction(function () use ($run, $bankLedgerId, $ctx) {
            $before = $run->toArray();
            $payslips = Payslip::query()->where('payroll_run_id', $run->id)->get();
            $totalNet = round((float) $payslips->sum('net_pay'), 2);
            if ($totalNet <= 0) {
                throw new RuntimeException('No net pay to disburse.');
            }

            $salaryPayable = $this->resolveLedger(null, 'Salary Payable', 'SAL-PAY');
            $this->voucherProvisioning->ensureCategory('PAYMENT', 'Payment', 'ACCOUNTING', true, false, 'NONE', 'payment');
            $type = $this->voucherProvisioning->ensureVoucherType('PAYMENT', $run->company_id);

            $voucher = $this->voucherService->store([
                'voucher_type_id' => $type->id,
                'voucher_date' => $data['paymentDate'] ?? $data['payment_date'] ?? now()->toDateString(),
                'company_id' => $run->company_id,
                'module' => 'PAYROLL',
                'remarks' => 'Salary disbursement '.$run->pay_period,
                'status' => 'active',
                'is_effecting' => true,
                'effects_account' => true,
                'effects_stock' => false,
                'voucher_entries' => [
                    $this->entry($salaryPayable, $totalNet, 0, 1, 'Salary payable'),
                    $this->entry($bankLedgerId, 0, $totalNet, 2, 'Bank payment'),
                ],
            ]);

            Payslip::query()
                ->where('payroll_run_id', $run->id)
                ->update([
                    'payment_status' => 'PAID',
                    'disbursed_by' => $ctx->userId,
                    'disbursed_at' => now(),
                    'disbursement_voucher_id' => $voucher->id,
                ]);

            $run->status = 'PAID';
            $run->payment_voucher_id = $voucher->id;
            $run->save();

            $csv = $this->buildNeftCsv($payslips);
            AuditLogger::log('PAYROLL', 'DISBURSEMENT', $run->id, 'DISBURSE', $ctx, null, $before, $run->fresh()->toArray(), $run->pay_period, null, $run->pay_period);

            return ['run' => $run->fresh(['payslips.items']), 'voucher' => $voucher, 'neft_csv' => $csv];
        });
    }

    public function voidRun(string $runId, string $reason, AuditContext $ctx): PayrollRun
    {
        $this->assertReason($reason);
        $run = PayrollRun::query()->findOrFail($runId);
        if (! in_array($run->status, ['APPROVED', 'FINALIZED', 'PAID'], true)) {
            throw new RuntimeException('Only approved or finalized payroll runs can be voided.');
        }

        return DB::transaction(function () use ($run, $reason, $ctx) {
            $before = $run->toArray();

            if ($run->payroll_voucher_id) {
                $this->reverseVoucher($run->payroll_voucher_id, 'Reversal of payroll run '.$run->pay_period.': '.$reason, $run->company_id);
            }

            if ($run->payment_voucher_id) {
                $this->reverseVoucher($run->payment_voucher_id, 'Reversal of salary disbursement '.$run->pay_period.': '.$reason, $run->company_id);
            }

            Payslip::query()
                ->where('payroll_run_id', $run->id)
                ->update([
                    'payment_status' => 'UNPAID',
                    'disbursed_by' => null,
                    'disbursed_at' => null,
                    'disbursement_voucher_id' => null,
                ]);

            MonthlyAttendanceSummary::query()
                ->where('pay_period', $run->pay_period)
                ->whereIn('employee_id', Payslip::query()->where('payroll_run_id', $run->id)->pluck('employee_id'))
                ->update(['is_locked' => false]);

            // Restore loan balances for the reversed run.
            $payslips = Payslip::query()->where('payroll_run_id', $run->id)->with('items')->get();
            $heads = PayHead::query()->whereIn('id', $payslips->flatMap(fn ($p) => $p->items->pluck('pay_head_id'))->unique()->values())->get()->keyBy('id');
            foreach ($payslips as $payslip) {
                $loanAmount = 0.0;
                foreach ($payslip->items as $item) {
                    $head = $heads->get($item->pay_head_id);
                    if (strtoupper((string) ($head?->code ?? '')) === 'LOAN_EMI') {
                        $loanAmount += (float) $item->computed_amount;
                    }
                }
                if ($loanAmount <= 0) {
                    continue;
                }
                $loans = EmployeeLoan::query()->where('employee_id', $payslip->employee_id)->orderBy('start_period')->get();
                $remaining = $loanAmount;
                foreach ($loans as $loan) {
                    if ($remaining <= 0) {
                        break;
                    }
                    $room = (float) $loan->principal_amount - (float) $loan->balance_amount;
                    $add = min($remaining, max(0, $room));
                    if ($add > 0) {
                        $loan->balance_amount = round((float) $loan->balance_amount + $add, 2);
                        $loan->status = 'ACTIVE';
                        $loan->save();
                        $remaining -= $add;
                    }
                }
            }

            $run->status = 'VOIDED';
            $run->voided_by = $ctx->userId;
            $run->voided_at = now();
            $run->void_reason = $reason;
            $run->save();

            AuditLogger::log('PAYROLL', 'PAYROLL_RUN', $run->id, 'VOID', $ctx, $reason, $before, $run->fresh()->toArray(), $run->pay_period, null, $run->pay_period);

            return $run->fresh();
        });
    }

    private function reverseVoucher(string $voucherId, string $remarks, ?string $companyId): void
    {
        $original = DB::table('voucher_entries')->where('voucher_id', $voucherId)->get();
        if ($original->isEmpty()) {
            return;
        }

        $reversalEntries = [];
        $order = 1;
        foreach ($original as $entry) {
            $reversalEntries[] = $this->entry($entry->account_ledger_id, (float) $entry->credit, (float) $entry->debit, $order++, 'Reversal');
        }

        $this->voucherProvisioning->ensureCategory('JOURNAL', 'Journal', 'ACCOUNTING', true, false, 'NONE', 'journal');
        $type = $this->voucherProvisioning->ensureVoucherType('JOURNAL', $companyId);
        $this->voucherService->store([
            'voucher_type_id' => $type->id,
            'voucher_date' => now()->toDateString(),
            'company_id' => $companyId,
            'module' => 'PAYROLL',
            'remarks' => $remarks,
            'status' => 'active',
            'is_effecting' => true,
            'effects_account' => true,
            'effects_stock' => false,
            'voucher_entries' => $reversalEntries,
        ]);
    }

    private function recalculatePayslip(Payslip $payslip): void
    {
        $rows = DB::table('payslip_items as pi')
            ->join('pay_heads as ph', 'ph.id', '=', 'pi.pay_head_id')
            ->where('pi.payslip_id', $payslip->id)
            ->select('pi.computed_amount', 'ph.pay_head_type')
            ->get();

        $gross = 0.0;
        $deductions = 0.0;
        $employer = 0.0;
        foreach ($rows as $row) {
            if (in_array($row->pay_head_type, ['EARNING', 'REIMBURSEMENT'], true)) {
                $gross += (float) $row->computed_amount;
            } elseif ($row->pay_head_type === 'DEDUCTION') {
                $deductions += (float) $row->computed_amount;
            } elseif ($row->pay_head_type === 'EMPLOYER_CONTRIBUTION') {
                $employer += (float) $row->computed_amount;
            }
        }

        $payslip->gross_earnings = round($gross, 2);
        $payslip->total_deductions = round($deductions, 2);
        $payslip->employer_contributions = round($employer, 2);
        $payslip->net_pay = round($gross - $deductions, 2);
        $payslip->save();
    }

    private function recalculateRun(PayrollRun $run): void
    {
        $payslips = Payslip::query()->where('payroll_run_id', $run->id)->get();
        $run->total_gross = round((float) $payslips->sum('gross_earnings'), 2);
        $run->total_deductions = round((float) $payslips->sum('total_deductions'), 2);
        $run->total_net_pay = round((float) $payslips->sum('net_pay'), 2);
        $run->total_employer_contrib = round((float) $payslips->sum('employer_contributions'), 2);
        $run->save();
    }

    private function assertReason(string $reason): void
    {
        if (strlen(trim($reason)) < 5) {
            throw new RuntimeException('A reason of at least 5 characters is required.');
        }
    }

    private function requiresMakerChecker(?string $companyId): bool
    {
        try {
            $settings = DB::connection('central')->table('companies')->where('id', $companyId)->value('settings');
            if ($settings) {
                $decoded = json_decode((string) $settings, true);
                if (is_array($decoded) && array_key_exists('require_maker_checker', $decoded)) {
                    return (bool) $decoded['require_maker_checker'];
                }
            }
        } catch (\Throwable) {
            // Central DB may be unavailable in isolated company tests.
        }

        return true;
    }

    private function resolveLedger(?string $ledgerId, string $name, string $code): string
    {
        if ($ledgerId && AccountLedger::query()->whereKey($ledgerId)->exists()) {
            return $ledgerId;
        }

        $ledger = AccountLedger::query()->where('name', $name)->first() ?? AccountLedger::query()->where('code', $code)->first();
        if ($ledger) {
            return $ledger->id;
        }

        $uniqueCode = $code;
        $i = 1;
        while (AccountLedger::query()->where('code', $uniqueCode)->exists()) {
            $uniqueCode = $code.'-'.$i++;
        }
        $uniqueName = $name;
        $i = 1;
        while (AccountLedger::query()->where('name', $uniqueName)->exists()) {
            $uniqueName = $name.' '.$i++;
        }

        $ledger = AccountLedger::query()->create([
            'name' => $uniqueName,
            'code' => $uniqueCode,
        ]);

        return $ledger->id;
    }

    private function entry(string $ledgerId, float $debit, float $credit, int $order, ?string $remarks = null): array
    {
        return [
            'account_ledger_id' => $ledgerId,
            'debit' => round($debit, 2),
            'credit' => round($credit, 2),
            'entry_order' => $order,
            'remarks' => $remarks,
        ];
    }

    private function buildNeftCsv($payslips): string
    {
        $lines = ['Beneficiary Name,Account Number,IFSC,Amount'];
        $employees = Employee::query()->whereIn('id', $payslips->pluck('employee_id'))->get()->keyBy('id');
        foreach ($payslips as $payslip) {
            $employee = $employees->get($payslip->employee_id);
            $name = trim(($employee?->first_name ?? '').' '.($employee?->last_name ?? ''));
            $lines[] = implode(',', [
                str_replace(',', ' ', $name),
                $employee?->bank_account_no ?? '',
                $employee?->ifsc_code ?? '',
                number_format((float) $payslip->net_pay, 2, '.', ''),
            ]);
        }

        return implode("\n", $lines);
    }
}
