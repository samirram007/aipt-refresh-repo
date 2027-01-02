<?php

namespace Tests\Feature;

use App\Modules\BaseModules\v1\AccountLedger\Models\AccountLedger;
use App\Modules\TransactionModules\v1\Payroll\Models\Employee;
use App\Modules\TransactionModules\v1\Payroll\Models\EmployeeLoan;
use App\Modules\TransactionModules\v1\Payroll\Models\EmployeeSalaryStructure;
use App\Modules\TransactionModules\v1\Payroll\Models\MonthlyAttendanceSummary;
use App\Modules\TransactionModules\v1\Payroll\Models\PayHead;
use App\Modules\TransactionModules\v1\Payroll\Models\Payslip;
use App\Modules\TransactionModules\v1\Payroll\Models\StatutoryTaxSlab;
use App\Modules\TransactionModules\v1\Payroll\Services\PayrollCalculatorService;
use App\Modules\TransactionModules\v1\Payroll\Services\PayrollRunService;
use App\Modules\TransactionModules\v1\Payroll\Services\SafeFormulaEvaluator;
use App\Support\AuditContext;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class PayrollModuleTest extends TestCase
{
    private string $companyId = 'company-pay-1';

    private AuditContext $maker;

    private AuditContext $checker;

    protected function setUp(): void
    {
        parent::setUp();

        Artisan::call('migrate', ['--database' => 'company', '--path' => 'database/module_migrations/master', '--force' => true]);
        Artisan::call('migrate', ['--database' => 'company', '--path' => 'database/module_migrations/fiscal', '--force' => true]);
        config(['database.default' => 'company']);
        $this->maker = new AuditContext('user-maker-1', $this->companyId, '127.0.0.1', 'phpunit', false);
        $this->checker = new AuditContext('user-checker-1', $this->companyId, '127.0.0.1', 'phpunit', true);
    }

    private function ledger(string $name, string $code): AccountLedger
    {
        return AccountLedger::query()->create(['name' => $name, 'code' => $code]);
    }

    private function seedPayroll(): array
    {
        $salaryExpense = $this->ledger('Salary & Wages A/c', 'SAL-WAGES');
        $salaryPayable = $this->ledger('Salary Payable A/c', 'SAL-PAYABLE');
        $bank = $this->ledger('HDFC Bank A/c', 'BANK-HDFC');

        $employee = Employee::query()->create([
            'company_id' => $this->companyId,
            'employee_code' => 'EMP-001',
            'first_name' => 'Asha',
            'last_name' => 'Roy',
            'date_of_joining' => '2025-01-01',
            'work_state' => 'West Bengal',
            'pan' => 'ABCDE1234F',
            'bank_account_no' => '1234567890',
            'ifsc_code' => 'HDFC0001234',
            'bank_name' => 'HDFC Bank',
            'is_pf_applicable' => true,
            'is_esi_applicable' => true,
            'is_pt_applicable' => true,
            'tax_regime' => 'NEW',
            'status' => 'ACTIVE',
        ]);

        $basic = PayHead::query()->create([
            'company_id' => $this->companyId,
            'name' => 'Basic Pay',
            'code' => 'BASIC',
            'pay_head_type' => 'EARNING',
            'calculation_type' => 'FLAT_RATE',
            'is_pf_wage' => true,
            'is_esi_wage' => true,
            'is_pt_wage' => true,
            'is_taxable' => true,
            'debit_ledger_id' => $salaryExpense->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $hra = PayHead::query()->create([
            'company_id' => $this->companyId,
            'name' => 'HRA',
            'code' => 'HRA',
            'pay_head_type' => 'EARNING',
            'calculation_type' => 'AS_COMPUTED_VALUE',
            'formula_expression' => 'BASIC * 0.40',
            'is_pf_wage' => false,
            'is_esi_wage' => true,
            'is_taxable' => true,
            'debit_ledger_id' => $salaryExpense->id,
            'sort_order' => 2,
            'is_active' => true,
        ]);
        $conveyance = PayHead::query()->create([
            'company_id' => $this->companyId,
            'name' => 'Conveyance',
            'code' => 'CONVEY',
            'pay_head_type' => 'EARNING',
            'calculation_type' => 'ON_ATTENDANCE',
            'is_taxable' => true,
            'debit_ledger_id' => $salaryExpense->id,
            'sort_order' => 3,
            'is_active' => true,
        ]);
        $bonus = PayHead::query()->create([
            'company_id' => $this->companyId,
            'name' => 'Bonus',
            'code' => 'BONUS',
            'pay_head_type' => 'EARNING',
            'calculation_type' => 'USER_DEFINED',
            'is_taxable' => true,
            'debit_ledger_id' => $salaryExpense->id,
            'sort_order' => 4,
            'is_active' => true,
        ]);

        $structure = EmployeeSalaryStructure::query()->create([
            'employee_id' => $employee->id,
            'effective_from' => '2026-12-01',
            'ctc_monthly' => 28500,
            'remarks' => 'Initial structure',
        ]);
        foreach ([[$basic, 20000], [$hra, 0], [$conveyance, 1000], [$bonus, 0]] as [$head, $amount]) {
            DB::table('employee_salary_structure_items')->insert([
                'id' => (string) Str::uuid(),
                'structure_id' => $structure->id,
                'pay_head_id' => $head->id,
                'amount_or_rate' => $amount,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        MonthlyAttendanceSummary::query()->create([
            'company_id' => $this->companyId,
            'employee_id' => $employee->id,
            'pay_period' => '2026-12',
            'calendar_days' => 30,
            'paid_days' => 15,
            'lop_days' => 15,
            'overtime_hours' => 0,
            'is_locked' => false,
        ]);

        StatutoryTaxSlab::query()->create([
            'company_id' => null,
            'tax_type' => 'PROFESSIONAL_TAX',
            'state_name' => 'West Bengal',
            'effective_from' => '2026-04-01',
            'min_amount' => 15001,
            'max_amount' => null,
            'tax_rate_percent' => 0,
            'flat_tax_amount' => 200,
            'wage_ceiling' => null,
        ]);

        $loan = EmployeeLoan::query()->create([
            'company_id' => $this->companyId,
            'employee_id' => $employee->id,
            'loan_ledger_id' => null,
            'principal_amount' => 5000,
            'emi_amount' => 1000,
            'balance_amount' => 5000,
            'start_period' => '2026-01',
            'status' => 'ACTIVE',
        ]);

        return compact('employee', 'basic', 'hra', 'conveyance', 'bonus', 'salaryExpense', 'salaryPayable', 'bank', 'loan');
    }

    public function test_formula_evaluator_is_sandboxed(): void
    {
        $eval = new SafeFormulaEvaluator;
        $this->assertEquals(8000.0, $eval->evaluate('BASIC * 0.40', ['BASIC' => 20000]));
        $this->assertEquals(1800.0, $eval->evaluate('MIN(BASIC, 15000) * 0.12', ['BASIC' => 20000]));
        $this->assertEquals(200.0, $eval->evaluate('MAX(100, ROUND(199.6))', []));
        $this->expectException(\InvalidArgumentException::class);
        $eval->evaluate('system("whoami")', []);
    }

    public function test_full_payroll_lifecycle_with_maker_checker_audit_and_vouchers(): void
    {
        $data = $this->seedPayroll();
        $calculator = app(PayrollCalculatorService::class);
        $runs = app(PayrollRunService::class);

        $run = $calculator->process(['companyId' => $this->companyId, 'payPeriod' => '2026-12'], $this->maker);
        $this->assertSame('DRAFT', $run->status);
        $this->assertSame($this->maker->userId, $run->processed_by);
        $this->assertEquals(28500.0, (float) $run->total_gross);
        $this->assertEquals(3000.0, (float) $run->total_deductions);
        $this->assertEquals(25500.0, (float) $run->total_net_pay);
        $this->assertEquals(1800.0, (float) $run->total_employer_contrib);

        $payslip = Payslip::query()->where('payroll_run_id', $run->id)->firstOrFail();
        $this->assertEquals(15.0, (float) $payslip->paid_days);
        $this->assertEquals(25500.0, (float) $payslip->net_pay);

        $items = DB::table('payslip_items as pi')
            ->join('pay_heads as ph', 'ph.id', '=', 'pi.pay_head_id')
            ->where('pi.payslip_id', $payslip->id)
            ->pluck('pi.computed_amount', 'ph.code');
        $this->assertEquals(20000.0, (float) $items['BASIC']);
        $this->assertEquals(8000.0, (float) $items['HRA']);
        $this->assertEquals(500.0, (float) $items['CONVEY']);
        $this->assertEquals(1800.0, (float) $items['PF_EMPLOYEE']);
        $this->assertEquals(200.0, (float) $items['PROFESSIONAL_TAX']);
        $this->assertEquals(1000.0, (float) $items['LOAN_EMI']);

        $summary = MonthlyAttendanceSummary::query()->where('employee_id', $data['employee']->id)->firstOrFail();
        $this->assertTrue((bool) $summary->is_locked);

        // Short reason rejected.
        try {
            $runs->adjustPayslip($payslip->id, [['payHeadId' => $data['bonus']->id, 'amount' => 2000]], 'no', $this->maker);
            $this->fail('Expected short reason rejection.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('at least 5', $e->getMessage());
        }

        $adjusted = $runs->adjustPayslip($payslip->id, [['payHeadId' => $data['bonus']->id, 'amount' => 2000]], 'Festival bonus approval', $this->maker);
        $this->assertEquals(30500.0, (float) $adjusted->gross_earnings);
        $this->assertEquals(27500.0, (float) $adjusted->net_pay);
        $this->assertDatabaseHas('payroll_audit_logs', [
            'entity_type' => 'PAYSLIP_ADJUSTMENT',
            'action' => 'MANUAL_OVERRIDE',
            'pay_period' => '2026-12',
            'performed_by' => $this->maker->userId,
        ]);
        $audit = DB::table('payroll_audit_logs')->where('entity_type', 'PAYSLIP_ADJUSTMENT')->first();
        $this->assertNotEmpty(json_decode($audit->old_values, true));
        $this->assertNotEmpty(json_decode($audit->new_values, true));

        // Maker cannot approve own run.
        try {
            $runs->approveRun($run->id, $this->maker);
            $this->fail('Expected maker-checker violation.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('Maker-checker', $e->getMessage());
        }

        $approved = $runs->approveRun($run->id, $this->checker);
        $this->assertSame('APPROVED', $approved->status);
        $this->assertSame($this->checker->userId, $approved->approved_by);

        $finalized = $runs->finalizeRun($run->id, $this->checker);
        $this->assertSame('FINALIZED', $finalized->status);
        $this->assertNotNull($finalized->payroll_voucher_id);
        $this->assertSame($this->checker->userId, $finalized->finalized_by);
        $this->assertEquals(4000.0, (float) $data['loan']->fresh()->balance_amount);

        $entries = DB::table('voucher_entries')->where('voucher_id', $finalized->payroll_voucher_id)->get();
        $this->assertGreaterThanOrEqual(4, $entries->count());
        $this->assertEquals(round($entries->sum('debit'), 2), round($entries->sum('credit'), 2));

        $disbursed = $runs->disburseRun($run->id, ['bankLedgerId' => $data['bank']->id], $this->checker);
        $this->assertSame('PAID', $disbursed['run']->status);
        $this->assertNotNull($disbursed['run']->payment_voucher_id);
        $this->assertStringContainsString('1234567890', $disbursed['neft_csv']);

        $payVoucherEntries = DB::table('voucher_entries')->where('voucher_id', $disbursed['run']->payment_voucher_id)->get();
        $this->assertEquals(27500.0, round((float) $payVoucherEntries->sum('debit'), 2));
        $this->assertEquals(27500.0, round((float) $payVoucherEntries->sum('credit'), 2));
        $this->assertSame('PAID', $payslip->fresh()->payment_status);

        $this->assertDatabaseHas('erp_audit_logs', ['module' => 'PAYROLL', 'entity_type' => 'PAYROLL_RUN', 'action' => 'FINALIZE']);
        $this->assertDatabaseHas('erp_audit_logs', ['module' => 'PAYROLL', 'entity_type' => 'DISBURSEMENT', 'action' => 'DISBURSE']);

        $voided = $runs->voidRun($run->id, 'Incorrect pay period selected', $this->checker);
        $this->assertSame('VOIDED', $voided->status);
        $this->assertSame($this->checker->userId, $voided->voided_by);
        $this->assertEquals(5000.0, (float) $data['loan']->fresh()->balance_amount);
        $this->assertDatabaseHas('erp_audit_logs', ['module' => 'PAYROLL', 'entity_type' => 'PAYROLL_RUN', 'action' => 'VOID']);
    }

    public function test_locked_attendance_edit_and_salary_revision_require_reason_and_keep_history(): void
    {
        $data = $this->seedPayroll();
        $runs = app(PayrollRunService::class);
        $summary = MonthlyAttendanceSummary::query()->where('employee_id', $data['employee']->id)->firstOrFail();
        $summary->is_locked = true;
        $summary->save();

        try {
            $runs->updateAttendance(['employeeId' => $data['employee']->id, 'payPeriod' => '2026-12', 'paidDays' => 20], '', $this->maker);
            $this->fail('Expected locked attendance reason requirement.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('at least 5', $e->getMessage());
        }

        $updated = $runs->updateAttendance(['employeeId' => $data['employee']->id, 'payPeriod' => '2026-12', 'paidDays' => 20], 'Approved leave correction', $this->maker);
        $this->assertEquals(20.0, (float) $updated->paid_days);
        $this->assertDatabaseHas('payroll_audit_logs', ['entity_type' => 'ATTENDANCE', 'performed_by' => $this->maker->userId]);

        $revised = $runs->storeSalaryStructure($data['employee']->id, [
            'effectiveFrom' => '2027-01-01',
            'ctcMonthly' => 35000,
            'items' => [['payHeadId' => $data['basic']->id, 'amountOrRate' => 25000]],
        ], 'Annual salary revision', $this->maker);
        $this->assertEquals('2027-01-01', $revised->effective_from->toDateString());
        $this->assertSame(2, EmployeeSalaryStructure::query()->where('employee_id', $data['employee']->id)->count());
    }

    public function test_tds_and_overtime_are_calculated(): void
    {
        $data = $this->seedPayroll();

        $overtime = PayHead::query()->create([
            'company_id' => $this->companyId,
            'name' => 'Overtime',
            'code' => 'OT',
            'pay_head_type' => 'EARNING',
            'calculation_type' => 'ON_OVERTIME',
            'is_taxable' => true,
            'debit_ledger_id' => $data['salaryExpense']->id,
            'sort_order' => 5,
            'is_active' => true,
        ]);
        $structure = EmployeeSalaryStructure::query()->where('employee_id', $data['employee']->id)->firstOrFail();
        DB::table('employee_salary_structure_items')->insert([
            'id' => (string) Str::uuid(),
            'structure_id' => $structure->id,
            'pay_head_id' => $overtime->id,
            'amount_or_rate' => 100,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $summary = MonthlyAttendanceSummary::query()->where('employee_id', $data['employee']->id)->firstOrFail();
        $summary->overtime_hours = 10;
        $summary->save();

        StatutoryTaxSlab::query()->create([
            'company_id' => null,
            'tax_type' => 'INCOME_TAX_NEW',
            'state_name' => null,
            'effective_from' => '2026-04-01',
            'min_amount' => 0,
            'max_amount' => 300000,
            'tax_rate_percent' => 0,
            'flat_tax_amount' => 0,
            'wage_ceiling' => null,
        ]);
        StatutoryTaxSlab::query()->create([
            'company_id' => null,
            'tax_type' => 'INCOME_TAX_NEW',
            'state_name' => null,
            'effective_from' => '2026-04-01',
            'min_amount' => 300000,
            'max_amount' => null,
            'tax_rate_percent' => 10,
            'flat_tax_amount' => 0,
            'wage_ceiling' => null,
        ]);

        $run = app(PayrollCalculatorService::class)->process(['companyId' => $this->companyId, 'payPeriod' => '2026-12'], $this->maker);
        $payslip = Payslip::query()->where('payroll_run_id', $run->id)->firstOrFail();

        $items = DB::table('payslip_items as pi')
            ->join('pay_heads as ph', 'ph.id', '=', 'pi.pay_head_id')
            ->where('pi.payslip_id', $payslip->id)
            ->pluck('pi.computed_amount', 'ph.code');

        // Overtime: 10 hours x 100.
        $this->assertEquals(1000.0, (float) $items['OT']);
        // Taxable monthly = 20000 + 8000 + 500 + 1000 = 29500; annual 354000; tax (354000 - 300000) * 10% / 12 = 450.
        $this->assertEquals(450.0, (float) $items['TDS']);
        $this->assertEquals(29500.0, (float) $payslip->gross_earnings);
        $this->assertEquals(3450.0, (float) $payslip->total_deductions);
        $this->assertEquals(26050.0, (float) $payslip->net_pay);
    }

    public function test_paid_run_void_reverses_payment_and_period_can_be_reprocessed(): void
    {
        $data = $this->seedPayroll();
        $runs = app(PayrollRunService::class);

        $run = app(PayrollCalculatorService::class)->process(['companyId' => $this->companyId, 'payPeriod' => '2026-12'], $this->maker);
        $runs->approveRun($run->id, $this->checker);
        $finalized = $runs->finalizeRun($run->id, $this->checker);
        $disbursed = $runs->disburseRun($run->id, ['bankLedgerId' => $data['bank']->id], $this->checker);
        $this->assertSame('PAID', $disbursed['run']->status);
        $this->assertNotNull($disbursed['run']->payment_voucher_id);

        $paymentVoucherId = $disbursed['run']->payment_voucher_id;
        $voided = $runs->voidRun($run->id, 'Bank transfer failed', $this->checker);

        $this->assertSame('VOIDED', $voided->status);
        $this->assertSame('UNPAID', Payslip::query()->where('payroll_run_id', $run->id)->firstOrFail()->payment_status);
        $this->assertDatabaseHas('vouchers', [
            'module' => 'PAYROLL',
            'remarks' => 'Reversal of salary disbursement 2026-12: Bank transfer failed',
        ]);
        $this->assertSame($paymentVoucherId, $voided->payment_voucher_id);

        $summary = MonthlyAttendanceSummary::query()->where('employee_id', $data['employee']->id)->firstOrFail();
        $this->assertFalse((bool) $summary->is_locked);

        $reprocessed = app(PayrollCalculatorService::class)->process(['companyId' => $this->companyId, 'payPeriod' => '2026-12'], $this->maker);
        $this->assertSame($run->id, $reprocessed->id);
        $this->assertSame('DRAFT', $reprocessed->status);
        $this->assertNull($reprocessed->voided_at);
        $this->assertEquals(28500.0, (float) $reprocessed->total_gross);
        $this->assertSame(1, Payslip::query()->where('payroll_run_id', $run->id)->count());
    }

    public function test_salary_structure_rejects_invalid_items(): void
    {
        $data = $this->seedPayroll();
        $runs = app(PayrollRunService::class);

        try {
            $runs->storeSalaryStructure($data['employee']->id, ['effectiveFrom' => '2027-02-01', 'ctcMonthly' => 30000, 'items' => []], 'Missing items reason', $this->maker);
            $this->fail('Empty salary structure items were accepted.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('At least one', $e->getMessage());
        }

        try {
            $runs->storeSalaryStructure($data['employee']->id, [
                'effectiveFrom' => '2027-02-01',
                'ctcMonthly' => 30000,
                'items' => [
                    ['payHeadId' => $data['basic']->id, 'amountOrRate' => 20000],
                    ['payHeadId' => $data['basic']->id, 'amountOrRate' => 10000],
                ],
            ], 'Duplicate head reason', $this->maker);
            $this->fail('Duplicate pay head was accepted.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('Duplicate', $e->getMessage());
        }

        try {
            $runs->storeSalaryStructure($data['employee']->id, [
                'effectiveFrom' => '2027-02-01',
                'ctcMonthly' => 30000,
                'items' => [['payHeadId' => $data['basic']->id, 'amountOrRate' => -100]],
            ], 'Negative amount reason', $this->maker);
            $this->fail('Negative structure amount was accepted.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('negative', $e->getMessage());
        }
    }

    public function test_voided_period_allows_negative_attendance_guard_and_adjustment_validation(): void
    {
        $data = $this->seedPayroll();
        $runs = app(PayrollRunService::class);

        try {
            $runs->updateAttendance(['employeeId' => $data['employee']->id, 'payPeriod' => '2026-12', 'paidDays' => -5], 'Negative days test', $this->maker);
            $this->fail('Negative paid days were accepted.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('negative', $e->getMessage());
        }

        $run = app(PayrollCalculatorService::class)->process(['companyId' => $this->companyId, 'payPeriod' => '2026-12'], $this->maker);
        $payslip = Payslip::query()->where('payroll_run_id', $run->id)->firstOrFail();

        try {
            $runs->adjustPayslip($payslip->id, [['payHeadId' => $data['bonus']->id, 'amount' => -100]], 'Negative adjustment test', $this->maker);
            $this->fail('Negative adjustment was accepted.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('negative', $e->getMessage());
        }
    }
}
