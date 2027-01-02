<?php

namespace Tests\Feature;

use App\Modules\BaseModules\v1\AccountLedger\Models\AccountLedger;
use App\Modules\TransactionModules\v1\Taxation\Models\CompanyTaxRegistration;
use App\Modules\TransactionModules\v1\Taxation\Models\GstTaxSlab;
use App\Modules\TransactionModules\v1\Taxation\Models\PartyTaxProfile;
use App\Modules\TransactionModules\v1\Taxation\Models\TaxHsnSacMaster;
use App\Modules\TransactionModules\v1\Taxation\Models\TaxLedgerMapping;
use App\Modules\TransactionModules\v1\Taxation\Models\TdsTcsSection;
use App\Modules\TransactionModules\v1\Taxation\Models\VoucherTaxLine;
use App\Modules\TransactionModules\v1\Taxation\Services\GstCalculatorService;
use App\Modules\TransactionModules\v1\Taxation\Services\TdsTcsService;
use App\Modules\TransactionModules\v1\Voucher\Contracts\VoucherServiceInterface;
use App\Services\VoucherProvisioningService;
use App\Support\AuditContext;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TaxationModuleTest extends TestCase
{
    private string $companyId = 'company-tax-1';

    private AuditContext $ctx;

    protected function setUp(): void
    {
        parent::setUp();

        Artisan::call('migrate', ['--database' => 'company', '--path' => 'database/module_migrations/master', '--force' => true]);
        Artisan::call('migrate', ['--database' => 'company', '--path' => 'database/module_migrations/fiscal', '--force' => true]);
        config(['database.default' => 'company']);
        $this->ctx = new AuditContext('user-tax-1', $this->companyId, '127.0.0.1', 'phpunit', true);
    }

    private function makeLedger(string $name, string $code, ?string $ledgerableType = null): AccountLedger
    {
        return AccountLedger::query()->create([
            'name' => $name,
            'code' => $code,
            'ledgerable_type' => $ledgerableType,
        ]);
    }

    private function makeTaxSetup(): array
    {
        $registration = CompanyTaxRegistration::query()->create([
            'company_id' => $this->companyId,
            'gstin' => '19ABCDE1234F1Z5',
            'state_code' => '19',
            'registration_type' => 'REGULAR',
            'pan_number' => 'ABCDE1234F',
            'effective_from' => '2026-04-01',
            'is_active' => true,
        ]);
        $hsn = TaxHsnSacMaster::query()->create([
            'company_id' => $this->companyId,
            'code' => '1001',
            'code_type' => 'HSN',
            'description' => 'Test goods',
            'is_active' => true,
        ]);
        $oldSlab = GstTaxSlab::query()->create([
            'company_id' => $this->companyId,
            'hsn_sac_id' => $hsn->id,
            'taxability_type' => 'TAXABLE',
            'effective_from' => '2026-04-01',
            'igst_rate' => 18,
            'cgst_rate' => 9,
            'sgst_rate' => 9,
            'cess_rate' => 0,
        ]);

        return [$registration, $hsn, $oldSlab];
    }

    public function test_gst_intra_state_inter_state_and_effective_dated_rates(): void
    {
        [$registration, $hsn, $oldSlab] = $this->makeTaxSetup();
        $customer = $this->makeLedger('Customer GST', 'CUS-GST', 'customer');
        PartyTaxProfile::query()->create([
            'account_ledger_id' => $customer->id,
            'gst_registration_type' => 'REGULAR',
            'gstin' => '19AAAAA1111A1Z5',
            'state_code' => '19',
            'pan' => 'AAAAA1111A',
        ]);

        $service = app(GstCalculatorService::class);
        $baseInput = [
            'companyId' => $this->companyId,
            'voucherDate' => '2026-12-31',
            'voucherCategoryCode' => 'SALES',
            'partyLedgerId' => $customer->id,
            'lines' => [
                ['stockItemId' => null, 'accountLedgerId' => null, 'hsnCode' => '1001', 'taxableAmount' => 1000, 'quantity' => 10, 'unitPrice' => 100],
            ],
        ];

        $intra = $service->calculate($baseInput);
        $this->assertFalse($intra['isInterState']);
        $this->assertSame('19', $intra['placeOfSupplyStateCode']);
        $this->assertEquals(90.0, $intra['lines'][0]['cgstAmount']);
        $this->assertEquals(90.0, $intra['lines'][0]['sgstAmount']);
        $this->assertEquals(0.0, $intra['lines'][0]['igstAmount']);
        $this->assertEquals(180.0, $intra['totals']['grandTotal'] - $intra['totals']['taxableValue']);

        $inter = $service->calculate(array_merge($baseInput, ['placeOfSupplyStateCode' => '27']));
        $this->assertTrue($inter['isInterState']);
        $this->assertEquals(180.0, $inter['lines'][0]['igstAmount']);
        $this->assertEquals(0.0, $inter['lines'][0]['cgstAmount']);
        $this->assertEquals(0.0, $inter['lines'][0]['sgstAmount']);

        // New effective-dated slab must not rewrite the old period.
        GstTaxSlab::query()->create([
            'company_id' => $this->companyId,
            'hsn_sac_id' => $hsn->id,
            'taxability_type' => 'TAXABLE',
            'effective_from' => '2026-12-01',
            'igst_rate' => 12,
            'cgst_rate' => 6,
            'sgst_rate' => 6,
        ]);

        $june = $service->calculate(array_merge($baseInput, ['voucherDate' => '2026-06-01']));
        $this->assertEquals(90.0, $june['lines'][0]['cgstAmount']);

        $december = $service->calculate(array_merge($baseInput, ['voucherDate' => '2026-12-15']));
        $this->assertEquals(60.0, $december['lines'][0]['cgstAmount']);
        $this->assertEquals(60.0, $december['lines'][0]['sgstAmount']);
    }

    public function test_gst_applies_reverse_charge_and_posts_balanced_tax_voucher(): void
    {
        [$registration, $hsn, $oldSlab] = $this->makeTaxSetup();
        $customer = $this->makeLedger('Customer Sales', 'CUS-SAL', 'customer');
        $sales = $this->makeLedger('Sales Account', 'SALES-ACC');
        $cgstLedger = $this->makeLedger('Output CGST', 'OUT-CGST');
        $sgstLedger = $this->makeLedger('Output SGST', 'OUT-SGST');

        PartyTaxProfile::query()->create([
            'account_ledger_id' => $customer->id,
            'gst_registration_type' => 'REGULAR',
            'state_code' => '19',
            'pan' => 'AAAAA1111A',
        ]);

        TaxLedgerMapping::query()->create([
            'company_id' => $this->companyId,
            'tax_component' => 'CGST',
            'direction' => 'OUTPUT',
            'rate_percent' => null,
            'account_ledger_id' => $cgstLedger->id,
        ]);
        TaxLedgerMapping::query()->create([
            'company_id' => $this->companyId,
            'tax_component' => 'SGST',
            'direction' => 'OUTPUT',
            'rate_percent' => null,
            'account_ledger_id' => $sgstLedger->id,
        ]);

        $provisioning = app(VoucherProvisioningService::class);
        $provisioning->ensureCategory('SALES', 'Sales', 'ACCOUNTING_INVENTORY', true, true, 'OUT', 'sales');
        $type = $provisioning->ensureVoucherType('SALES', $this->companyId);

        $voucher = app(VoucherServiceInterface::class)->store([
            'voucher_type_id' => $type->id,
            'voucher_date' => '2026-12-31',
            'company_id' => $this->companyId,
            'module' => 'SALES',
            'party_ledger_id' => $customer->id,
            'total_amount' => 1000,
            'voucher_entries' => [
                ['account_ledger_id' => $customer->id, 'debit' => 1000, 'credit' => 0],
                ['account_ledger_id' => $sales->id, 'debit' => 0, 'credit' => 1000],
            ],
            'tax_calculation' => [
                'voucherCategoryCode' => 'SALES',
                'voucherDate' => '2026-12-31',
                'partyLedgerId' => $customer->id,
                'lines' => [
                    ['hsnCode' => '1001', 'taxableAmount' => 1000, 'quantity' => 10, 'unitPrice' => 100],
                ],
            ],
        ]);

        $this->assertDatabaseHas('voucher_tax_lines', [
            'voucher_id' => $voucher->id,
            'hsn_sac_code' => '1001',
            'taxable_value' => 1000,
        ]);
        $this->assertSame(1, VoucherTaxLine::query()->where('voucher_id', $voucher->id)->count());

        $entries = DB::table('voucher_entries')->where('voucher_id', $voucher->id)->get();
        $this->assertEquals(round($entries->sum('debit'), 2), round($entries->sum('credit'), 2));
        $this->assertEquals(1180.0, round($entries->sum('debit'), 2));
        $this->assertEquals(90.0, round((float) $entries->where('account_ledger_id', $cgstLedger->id)->sum('credit'), 2));
        $this->assertEquals(90.0, round((float) $entries->where('account_ledger_id', $sgstLedger->id)->sum('credit'), 2));

        // Reverse charge slab: compute RCM amount and keep it out of vendor payable.
        $oldSlab->is_reverse_charge = true;
        $oldSlab->save();
        $rcm = app(GstCalculatorService::class)->calculate([
            'companyId' => $this->companyId,
            'voucherDate' => '2026-12-31',
            'voucherCategoryCode' => 'PURCHASE',
            'partyLedgerId' => $customer->id,
            'lines' => [
                ['hsnCode' => '1001', 'taxableAmount' => 1000, 'quantity' => 10, 'unitPrice' => 100],
            ],
        ]);
        $this->assertTrue($rcm['lines'][0]['isReverseCharge']);
        $this->assertEquals(180.0, $rcm['rcm']['total']);
    }

    public function test_tds_rate_pan_threshold_and_lower_deduction_certificate(): void
    {
        $vendor = $this->makeLedger('Vendor TDS', 'VEN-TDS', 'supplier');
        $payable = $this->makeLedger('TDS Payable', 'TDS-PAY');
        $section = TdsTcsSection::query()->create([
            'company_id' => $this->companyId,
            'tax_category' => 'TDS',
            'section_code' => '194J_TECH',
            'nature_of_payment' => 'Technical services',
            'effective_from' => '2026-04-01',
            'single_txn_threshold' => 30000,
            'annual_aggregate_threshold' => 0,
            'rate_with_pan' => 10,
            'rate_without_pan' => 20,
            'payable_ledger_id' => $payable->id,
            'is_active' => true,
        ]);
        $profile = PartyTaxProfile::query()->create([
            'account_ledger_id' => $vendor->id,
            'gst_registration_type' => 'REGULAR',
            'pan' => 'ABCDE1234F',
            'state_code' => '19',
            'is_tds_applicable' => true,
            'default_tds_section_id' => $section->id,
        ]);

        $service = app(TdsTcsService::class);
        $withPan = $service->calculate([
            'companyId' => $this->companyId,
            'taxCategory' => 'TDS',
            'voucherDate' => '2026-12-31',
            'partyLedgerId' => $vendor->id,
            'baseAmount' => 50000,
        ]);
        $this->assertTrue($withPan['applicable']);
        $this->assertEquals(10.0, $withPan['appliedRate']);
        $this->assertEquals(5000.0, $withPan['taxAmount']);

        $below = $service->calculate([
            'companyId' => $this->companyId,
            'taxCategory' => 'TDS',
            'voucherDate' => '2026-12-31',
            'partyLedgerId' => $vendor->id,
            'baseAmount' => 20000,
        ]);
        $this->assertFalse($below['applicable']);
        $this->assertEquals('THRESHOLD_NOT_MET', $below['reason']);

        $profile->pan = null;
        $profile->lower_deduction_cert_no = 'LDC-1';
        $profile->lower_deduction_rate = 5;
        $profile->lower_deduction_valid_to = '2027-03-31';
        $profile->save();

        $lower = $service->calculate([
            'companyId' => $this->companyId,
            'taxCategory' => 'TDS',
            'voucherDate' => '2026-12-31',
            'partyLedgerId' => $vendor->id,
            'baseAmount' => 50000,
        ]);
        $this->assertEquals(5.0, $lower['appliedRate']);
        $this->assertEquals(2500.0, $lower['taxAmount']);
        $this->assertNull($lower['panQuoted']);
    }
}
