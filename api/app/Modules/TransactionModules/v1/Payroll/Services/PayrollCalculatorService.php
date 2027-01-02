<?php

namespace App\Modules\TransactionModules\v1\Payroll\Services;

use App\Modules\TransactionModules\v1\Payroll\Models\Employee;
use App\Modules\TransactionModules\v1\Payroll\Models\EmployeeLoan;
use App\Modules\TransactionModules\v1\Payroll\Models\EmployeeSalaryStructure;
use App\Modules\TransactionModules\v1\Payroll\Models\MonthlyAttendanceSummary;
use App\Modules\TransactionModules\v1\Payroll\Models\PayHead;
use App\Modules\TransactionModules\v1\Payroll\Models\PayrollRun;
use App\Modules\TransactionModules\v1\Payroll\Models\Payslip;
use App\Modules\TransactionModules\v1\Payroll\Models\PayslipItem;
use App\Modules\TransactionModules\v1\Payroll\Models\StatutoryTaxSlab;
use App\Services\AuditLogger;
use App\Support\AuditContext;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class PayrollCalculatorService
{
    public function __construct(private SafeFormulaEvaluator $formula) {}

    public function process(array $data, AuditContext $ctx): PayrollRun
    {
        $payPeriod = (string) ($data['payPeriod'] ?? $data['pay_period'] ?? '');
        if (! preg_match('/^\d{4}-\d{2}$/', $payPeriod)) {
            throw new InvalidArgumentException('payPeriod must be in YYYY-MM format.');
        }

        $companyId = $data['companyId'] ?? $data['company_id'] ?? $ctx->companyId;
        $ctxCompany = $ctx->companyId;
        $effectiveCtx = new AuditContext(
            $ctx->userId,
            $companyId ?? $ctxCompany,
            $ctx->ipAddress,
            $ctx->userAgent,
            $ctx->isAdmin,
        );

        $start = Carbon::createFromFormat('Y-m', $payPeriod)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        return DB::transaction(function () use ($payPeriod, $companyId, $start, $end, $effectiveCtx) {
            $existing = PayrollRun::query()
                ->where('pay_period', $payPeriod)
                ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
                ->orderByDesc('created_at')
                ->first();

            if ($existing && in_array($existing->status, ['FINALIZED', 'PAID'], true)) {
                throw new RuntimeException('Payroll run is finalized and cannot be refreshed.');
            }

            if ($existing && $existing->status === 'APPROVED') {
                throw new RuntimeException('Payroll run is approved and cannot be refreshed.');
            }

            $before = $existing?->toArray();
            $wasVoided = $existing && $existing->status === 'VOIDED';

            $run = $existing ?? new PayrollRun;
            $run->company_id = $companyId;
            $run->pay_period = $payPeriod;
            $run->period_start_date = $start->toDateString();
            $run->period_end_date = $end->toDateString();
            $run->status = 'DRAFT';
            $run->processed_by = $effectiveCtx->userId;
            $run->processed_at = now();

            if ($wasVoided) {
                // Reuse the period row so the unique (company_id, pay_period) key holds.
                $run->approved_by = null;
                $run->approved_at = null;
                $run->finalized_by = null;
                $run->finalized_at = null;
                $run->payroll_voucher_id = null;
                $run->payment_voucher_id = null;
                $run->voided_by = null;
                $run->voided_at = null;
                $run->void_reason = null;
            }

            if ($existing) {
                $payslipIds = Payslip::query()->where('payroll_run_id', $existing->id)->pluck('id');
                if ($payslipIds->isNotEmpty()) {
                    DB::table('payslip_items')->whereIn('payslip_id', $payslipIds)->delete();
                    DB::table('payslips')->whereIn('id', $payslipIds)->delete();
                }
            }

            $run->save();

            $employees = Employee::query()
                ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
                ->whereIn('status', ['ACTIVE', 'ON_NOTICE'])
                ->whereDate('date_of_joining', '<=', $end->toDateString())
                ->where(function ($q) use ($start) {
                    $q->whereNull('date_of_exit')->orWhereDate('date_of_exit', '>=', $start->toDateString());
                })
                ->get();

            $totalGross = 0.0;
            $totalDeductions = 0.0;
            $totalNet = 0.0;
            $totalEmployer = 0.0;

            foreach ($employees as $employee) {
                $summary = $this->attendanceFor($employee, $companyId, $payPeriod, (float) $end->daysInMonth);

                $structure = EmployeeSalaryStructure::query()
                    ->where('employee_id', $employee->id)
                    ->whereDate('effective_from', '<=', $end->toDateString())
                    ->orderByDesc('effective_from')
                    ->first();

                if (! $structure) {
                    continue;
                }

                $items = $this->computePayslipItems($employee, $structure, $summary, $companyId, $payPeriod, $end);

                $gross = 0.0;
                $deductions = 0.0;
                $employer = 0.0;
                foreach ($items as $item) {
                    if (in_array($item['pay_head_type'], ['EARNING', 'REIMBURSEMENT'], true)) {
                        $gross += $item['computed_amount'];
                    } elseif ($item['pay_head_type'] === 'DEDUCTION') {
                        $deductions += $item['computed_amount'];
                    } elseif ($item['pay_head_type'] === 'EMPLOYER_CONTRIBUTION') {
                        $employer += $item['computed_amount'];
                    }
                }
                $gross = round($gross, 2);
                $deductions = round($deductions, 2);
                $employer = round($employer, 2);
                $net = round($gross - $deductions, 2);

                $payslip = Payslip::query()->create([
                    'payroll_run_id' => $run->id,
                    'employee_id' => $employee->id,
                    'paid_days' => $summary->paid_days,
                    'lop_days' => $summary->lop_days,
                    'gross_earnings' => $gross,
                    'total_deductions' => $deductions,
                    'net_pay' => $net,
                    'employer_contributions' => $employer,
                    'payment_status' => 'UNPAID',
                ]);

                foreach ($items as $item) {
                    PayslipItem::query()->create([
                        'payslip_id' => $payslip->id,
                        'pay_head_id' => $item['pay_head_id'],
                        'pay_head_type' => $item['pay_head_type'],
                        'computed_amount' => round($item['computed_amount'], 2),
                    ]);
                }

                $summary->is_locked = true;
                $summary->save();

                $totalGross += $gross;
                $totalDeductions += $deductions;
                $totalNet += $net;
                $totalEmployer += $employer;
            }

            $run->total_gross = round($totalGross, 2);
            $run->total_deductions = round($totalDeductions, 2);
            $run->total_net_pay = round($totalNet, 2);
            $run->total_employer_contrib = round($totalEmployer, 2);
            $run->save();

            AuditLogger::log(
                'PAYROLL',
                'PAYROLL_RUN',
                $run->id,
                $existing ? 'UPDATE' : 'CREATE',
                $effectiveCtx,
                null,
                $before,
                $run->fresh()->toArray(),
                $payPeriod,
                null,
                $payPeriod,
            );

            return $run->fresh(['payslips.items']);
        });
    }

    private function attendanceFor(Employee $employee, ?string $companyId, string $payPeriod, float $calendarDays): MonthlyAttendanceSummary
    {
        $summary = MonthlyAttendanceSummary::query()
            ->where('employee_id', $employee->id)
            ->where('pay_period', $payPeriod)
            ->first();

        if ($summary) {
            if ((float) $summary->calendar_days <= 0) {
                $summary->calendar_days = $calendarDays;
                if ((float) $summary->paid_days <= 0 && (float) $summary->lop_days <= 0) {
                    $summary->paid_days = $calendarDays;
                }
                $summary->save();
            }

            return $summary;
        }

        return MonthlyAttendanceSummary::query()->create([
            'company_id' => $companyId,
            'employee_id' => $employee->id,
            'pay_period' => $payPeriod,
            'calendar_days' => $calendarDays,
            'paid_days' => $calendarDays,
            'lop_days' => 0,
            'overtime_hours' => 0,
            'is_locked' => false,
        ]);
    }

    /** @return array<int, array{pay_head_id:string,pay_head_type:string,computed_amount:float}> */
    private function computePayslipItems(
        Employee $employee,
        EmployeeSalaryStructure $structure,
        MonthlyAttendanceSummary $summary,
        ?string $companyId,
        string $payPeriod,
        Carbon $periodEnd,
    ): array {
        $structureItems = DB::table('employee_salary_structure_items as si')
            ->join('pay_heads as ph', 'ph.id', '=', 'si.pay_head_id')
            ->where('si.structure_id', $structure->id)
            ->orderBy('ph.sort_order')
            ->orderBy('ph.code')
            ->select('si.*', 'ph.code as head_code', 'ph.pay_head_type', 'ph.calculation_type', 'ph.formula_expression as head_formula', 'ph.is_pf_wage', 'ph.is_esi_wage', 'ph.is_pt_wage', 'ph.is_taxable')
            ->get();

        $calendarDays = (float) $summary->calendar_days ?: 1.0;
        $paidDays = (float) $summary->paid_days;
        $proration = $calendarDays > 0 ? min(1.0, $paidDays / $calendarDays) : 1.0;

        $variables = [];
        $items = [];
        $includedCodes = [];

        foreach ($structureItems as $row) {
            $calcType = strtoupper((string) $row->calculation_type);
            $rate = (float) $row->amount_or_rate;
            $amount = 0.0;

            if ($calcType === 'FLAT_RATE' || $calcType === 'USER_DEFINED' || $calcType === 'ON_PRODUCTION') {
                $amount = $rate;
            } elseif ($calcType === 'ON_ATTENDANCE') {
                $amount = $rate * $proration;
            } elseif ($calcType === 'ON_OVERTIME') {
                $amount = $rate * (float) $summary->overtime_hours;
            } elseif ($calcType === 'AS_COMPUTED_VALUE') {
                $formula = trim((string) ($row->override_formula ?: $row->head_formula));
                if ($formula !== '') {
                    $amount = $this->formula->evaluate($formula, $variables);
                } else {
                    $amount = $rate;
                }
            }

            $amount = round($amount, 2);
            $code = strtoupper((string) $row->head_code);
            $variables[$code] = $amount;
            $includedCodes[] = $code;

            $items[] = [
                'pay_head_id' => $row->pay_head_id,
                'pay_head_type' => $row->pay_head_type,
                'computed_amount' => $amount,
            ];
        }

        $grossEarnings = 0.0;
        $taxableEarnings = 0.0;
        $pfWageSum = 0.0;
        foreach ($structureItems as $index => $row) {
            $type = strtoupper((string) $row->pay_head_type);
            $amount = $items[$index]['computed_amount'];
            if (in_array($type, ['EARNING', 'REIMBURSEMENT'], true)) {
                $grossEarnings += $amount;
                if ((bool) ($row->is_taxable ?? true)) {
                    $taxableEarnings += $amount;
                }
            }
            if ($type === 'EARNING' && (bool) $row->is_pf_wage) {
                $pfWageSum += $amount;
            }
        }
        $grossEarnings = round($grossEarnings, 2);
        $taxableEarnings = round($taxableEarnings, 2);

        // PF (employee and employer)
        if ($employee->is_pf_applicable && ! $this->hasCode($includedCodes, ['PF_EMPLOYEE', 'EMPLOYEE_PF'])) {
            $pfSlab = $this->latestSlab('PF', $companyId, $periodEnd);
            $ceiling = $pfSlab?->wage_ceiling !== null ? (float) $pfSlab->wage_ceiling : 15000.0;
            $pfWage = min($pfWageSum, $ceiling);
            $pfEmployee = round($pfWage * 0.12, 2);
            $pfEmployer = round($pfWage * 0.12, 2);

            $pfHead = $this->ensurePayHead($companyId, 'PF_EMPLOYEE', 'Employee PF', 'DEDUCTION');
            $items[] = ['pay_head_id' => $pfHead->id, 'pay_head_type' => 'DEDUCTION', 'computed_amount' => $pfEmployee];
            $includedCodes[] = 'PF_EMPLOYEE';

            if (! $this->hasCode($includedCodes, ['PF_EMPLOYER', 'EMPLOYER_PF'])) {
                $empHead = $this->ensurePayHead($companyId, 'PF_EMPLOYER', 'Employer PF', 'EMPLOYER_CONTRIBUTION');
                $items[] = ['pay_head_id' => $empHead->id, 'pay_head_type' => 'EMPLOYER_CONTRIBUTION', 'computed_amount' => $pfEmployer];
                $includedCodes[] = 'PF_EMPLOYER';
            }
        }

        // ESI (employee and employer)
        if ($employee->is_esi_applicable && ! $this->hasCode($includedCodes, ['ESI_EMPLOYEE', 'EMPLOYEE_ESI'])) {
            $esiSlab = $this->latestSlab('ESI', $companyId, $periodEnd);
            $ceiling = $esiSlab?->wage_ceiling !== null ? (float) $esiSlab->wage_ceiling : 21000.0;
            if ($grossEarnings <= $ceiling) {
                $esiEmployee = ceil($grossEarnings * 0.0075 * 100) / 100;
                $esiEmployer = ceil($grossEarnings * 0.0325 * 100) / 100;

                $esiHead = $this->ensurePayHead($companyId, 'ESI_EMPLOYEE', 'Employee ESI', 'DEDUCTION');
                $items[] = ['pay_head_id' => $esiHead->id, 'pay_head_type' => 'DEDUCTION', 'computed_amount' => $esiEmployee];
                $includedCodes[] = 'ESI_EMPLOYEE';

                if (! $this->hasCode($includedCodes, ['ESI_EMPLOYER', 'EMPLOYER_ESI'])) {
                    $empHead = $this->ensurePayHead($companyId, 'ESI_EMPLOYER', 'Employer ESI', 'EMPLOYER_CONTRIBUTION');
                    $items[] = ['pay_head_id' => $empHead->id, 'pay_head_type' => 'EMPLOYER_CONTRIBUTION', 'computed_amount' => $esiEmployer];
                    $includedCodes[] = 'ESI_EMPLOYER';
                }
            }
        }

        // Professional Tax
        if ($employee->is_pt_applicable && ! $this->hasCode($includedCodes, ['PROFESSIONAL_TAX', 'PT'])) {
            $ptAmount = $this->professionalTax((string) ($employee->work_state ?? ''), $companyId, $periodEnd, $grossEarnings);
            if ($ptAmount > 0) {
                $ptHead = $this->ensurePayHead($companyId, 'PROFESSIONAL_TAX', 'Professional Tax', 'DEDUCTION');
                $items[] = ['pay_head_id' => $ptHead->id, 'pay_head_type' => 'DEDUCTION', 'computed_amount' => round($ptAmount, 2)];
                $includedCodes[] = 'PROFESSIONAL_TAX';
            }
        }

        // Income tax (TDS) from effective-dated annual slabs for the employee tax regime.
        if ($taxableEarnings > 0 && ! $this->hasCode($includedCodes, ['TDS', 'INCOME_TAX'])) {
            $tds = $this->monthlyIncomeTax((string) ($employee->tax_regime ?: 'NEW'), $taxableEarnings, $companyId, $periodEnd);
            if ($tds > 0) {
                $tdsHead = $this->ensurePayHead($companyId, 'TDS', 'Income Tax (TDS)', 'DEDUCTION');
                $items[] = ['pay_head_id' => $tdsHead->id, 'pay_head_type' => 'DEDUCTION', 'computed_amount' => $tds];
                $includedCodes[] = 'TDS';
            }
        }

        // Employee loan EMI
        if (! $this->hasCode($includedCodes, ['LOAN_EMI'])) {
            $loans = EmployeeLoan::query()
                ->where('employee_id', $employee->id)
                ->where('status', 'ACTIVE')
                ->where('start_period', '<=', $payPeriod)
                ->where('balance_amount', '>', 0)
                ->get();

            $emiTotal = 0.0;
            foreach ($loans as $loan) {
                $emiTotal += min((float) $loan->emi_amount, (float) $loan->balance_amount);
            }
            if ($emiTotal > 0) {
                $loanHead = $this->ensurePayHead($companyId, 'LOAN_EMI', 'Loan Recovery', 'DEDUCTION');
                $items[] = ['pay_head_id' => $loanHead->id, 'pay_head_type' => 'DEDUCTION', 'computed_amount' => round($emiTotal, 2)];
                $includedCodes[] = 'LOAN_EMI';
            }
        }

        return $items;
    }

    private function hasCode(array $codes, array $candidates): bool
    {
        foreach ($candidates as $candidate) {
            if (in_array($candidate, $codes, true)) {
                return true;
            }
        }

        return false;
    }

    private function latestSlab(string $taxType, ?string $companyId, Carbon $periodEnd): ?StatutoryTaxSlab
    {
        return StatutoryTaxSlab::query()
            ->where('tax_type', $taxType)
            ->where(function ($q) use ($companyId) {
                $q->whereNull('company_id');
                if ($companyId) {
                    $q->orWhere('company_id', $companyId);
                }
            })
            ->whereDate('effective_from', '<=', $periodEnd->toDateString())
            ->orderByRaw('company_id IS NULL ASC')
            ->orderByDesc('effective_from')
            ->first();
    }

    private function monthlyIncomeTax(string $regime, float $monthlyTaxable, ?string $companyId, Carbon $periodEnd): float
    {
        $taxType = 'INCOME_TAX_'.strtoupper($regime);
        $slabs = StatutoryTaxSlab::query()
            ->where('tax_type', $taxType)
            ->where(function ($q) use ($companyId) {
                $q->whereNull('company_id');
                if ($companyId) {
                    $q->orWhere('company_id', $companyId);
                }
            })
            ->whereDate('effective_from', '<=', $periodEnd->toDateString())
            ->orderBy('min_amount')
            ->get();

        if ($slabs->isEmpty()) {
            return 0.0;
        }

        $annual = round($monthlyTaxable * 12, 2);
        $annualTax = 0.0;

        foreach ($slabs as $slab) {
            $min = (float) $slab->min_amount;
            $max = $slab->max_amount !== null ? (float) $slab->max_amount : $annual;
            if ($annual <= $min) {
                continue;
            }
            $portion = min($annual, $max) - $min;
            if ($portion <= 0) {
                continue;
            }
            $annualTax += $portion * ((float) $slab->tax_rate_percent / 100);
            $annualTax += (float) $slab->flat_tax_amount;
        }

        return round($annualTax / 12, 2);
    }

    private function professionalTax(string $stateName, ?string $companyId, Carbon $periodEnd, float $gross): float
    {
        $query = StatutoryTaxSlab::query()
            ->where('tax_type', 'PROFESSIONAL_TAX')
            ->where('state_name', $stateName)
            ->whereDate('effective_from', '<=', $periodEnd->toDateString())
            ->where('min_amount', '<=', $gross)
            ->where(function ($q) use ($gross) {
                $q->whereNull('max_amount')->orWhere('max_amount', '>=', $gross);
            });

        $query->where(function ($q) use ($companyId) {
            $q->whereNull('company_id');
            if ($companyId) {
                $q->orWhere('company_id', $companyId);
            }
        });

        $slab = $query->orderByDesc('effective_from')->orderBy('min_amount')->first();
        if (! $slab) {
            return 0.0;
        }

        return (float) $slab->flat_tax_amount + ($gross * (float) $slab->tax_rate_percent / 100);
    }

    private function ensurePayHead(?string $companyId, string $code, string $name, string $type): PayHead
    {
        $existing = PayHead::query()
            ->where('code', $code)
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId), fn ($q) => $q->whereNull('company_id'))
            ->first();
        if ($existing) {
            return $existing;
        }

        return PayHead::query()->create([
            'company_id' => $companyId,
            'name' => $name,
            'code' => $code,
            'pay_head_type' => $type,
            'calculation_type' => 'AS_COMPUTED_VALUE',
            'is_active' => true,
            'sort_order' => 0,
        ]);
    }
}
