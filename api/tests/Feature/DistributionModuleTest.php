<?php

namespace Tests\Feature;

use App\Modules\BaseModules\v1\AccountLedger\Models\AccountLedger;
use App\Modules\TransactionModules\v1\Distribution\Exceptions\CreditLimitExceededException;
use App\Modules\TransactionModules\v1\Distribution\Models\ItemBatch;
use App\Modules\TransactionModules\v1\Distribution\Models\PartyDistributionProfile;
use App\Modules\TransactionModules\v1\Distribution\Models\PriceList;
use App\Modules\TransactionModules\v1\Distribution\Models\PriceListItem;
use App\Modules\TransactionModules\v1\Distribution\Models\TradeScheme;
use App\Modules\TransactionModules\v1\Distribution\Models\TradeSchemeRule;
use App\Modules\TransactionModules\v1\Distribution\Services\BatchService;
use App\Modules\TransactionModules\v1\Distribution\Services\CreditControlService;
use App\Modules\TransactionModules\v1\Distribution\Services\FulfillmentService;
use App\Modules\TransactionModules\v1\Distribution\Services\PricingService;
use App\Services\VoucherProvisioningService;
use App\Support\AuditContext;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class DistributionModuleTest extends TestCase
{
    private string $companyId = 'company-dist-1';

    protected function setUp(): void
    {
        parent::setUp();

        Artisan::call('migrate', ['--database' => 'company', '--path' => 'database/module_migrations/master', '--force' => true]);
        Artisan::call('migrate', ['--database' => 'company', '--path' => 'database/module_migrations/fiscal', '--force' => true]);
        config(['database.default' => 'company']);
    }

    private function insertStockItem(string $id, string $name): void
    {
        DB::table('stock_items')->insert([
            'id' => $id,
            'name' => $name,
            'code' => 'SKU-'.substr($id, 0, 6),
            'type_of_supply' => 'goods',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function insertStorageUnit(string $id, string $name): void
    {
        DB::table('storage_units')->insert([
            'id' => $id,
            'name' => $name,
            'storage_unit_type' => 'WAREHOUSE',
            'storage_unit_category' => 'PHYSICAL',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function insertVoucher(?string $typeId, string $date, array $extra = []): string
    {
        $id = (string) Str::uuid();
        DB::table('vouchers')->insert(array_merge([
            'id' => $id,
            'voucher_no' => 'V-'.Str::upper(Str::random(8)),
            'voucher_date' => $date,
            'voucher_type_id' => $typeId ?? (string) Str::uuid(),
            'company_id' => $this->companyId,
            'is_cancelled' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ], $extra));

        return $id;
    }

    private function addInboundBatchStock(string $typeId, string $stockItemId, string $storageUnitId, string $batchId, float $qty, string $date): void
    {
        $voucherId = $this->insertVoucher($typeId, $date);
        $journalId = (string) Str::uuid();
        DB::table('stock_journals')->insert([
            'id' => $journalId,
            'journal_no' => 'JRN-'.Str::upper(Str::random(6)),
            'journal_date' => $date,
            'voucher_id' => $voucherId,
            'type' => 'in',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $entryId = (string) Str::uuid();
        DB::table('stock_journal_entries')->insert([
            'id' => $entryId,
            'stock_journal_id' => $journalId,
            'stock_item_id' => $stockItemId,
            'storage_unit_id' => $storageUnitId,
            'actual_quantity' => $qty,
            'billing_quantity' => $qty,
            'movement_type' => 'in',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('stock_journal_storage_unit_entries')->insert([
            'id' => (string) Str::uuid(),
            'stock_journal_entry_id' => $entryId,
            'storage_unit_id' => $storageUnitId,
            'item_batch_id' => $batchId,
            'actual_quantity' => $qty,
            'billing_quantity' => $qty,
            'billed_quantity' => $qty,
            'movement_type' => 'in',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_fefo_batch_allocation_excludes_expired_and_throws_when_short(): void
    {
        $stockId = (string) Str::uuid();
        $unitId = (string) Str::uuid();
        $this->insertStockItem($stockId, 'Paracetamol 500mg');
        $this->insertStorageUnit($unitId, 'Main Warehouse');

        $provisioning = app(VoucherProvisioningService::class);
        $provisioning->ensureCategory('PURCHASE', 'Purchase', 'ACCOUNTING_INVENTORY', true, true, 'IN', 'purchase');
        $type = $provisioning->ensureVoucherType('PURCHASE', $this->companyId);

        $batchExpired = ItemBatch::query()->create(['company_id' => $this->companyId, 'stock_item_id' => $stockId, 'batch_no' => 'B-EXP', 'expiry_date' => '2026-11-01', 'is_active' => true]);
        $batchB = ItemBatch::query()->create(['company_id' => $this->companyId, 'stock_item_id' => $stockId, 'batch_no' => 'B-DEC27', 'expiry_date' => '2027-12-15', 'is_active' => true]);
        $batchA = ItemBatch::query()->create(['company_id' => $this->companyId, 'stock_item_id' => $stockId, 'batch_no' => 'B-JUN27', 'expiry_date' => '2027-06-01', 'is_active' => true]);

        $this->addInboundBatchStock($type->id, $stockId, $unitId, $batchA->id, 10, '2026-01-10');
        $this->addInboundBatchStock($type->id, $stockId, $unitId, $batchB->id, 5, '2026-01-11');
        $this->addInboundBatchStock($type->id, $stockId, $unitId, $batchExpired->id, 4, '2026-01-12');

        $service = app(BatchService::class);
        $available = $service->availableBatches($stockId, $unitId, '2026-12-31');
        $this->assertCount(2, $available);
        $this->assertSame($batchA->id, $available[0]['itemBatchId']);
        $this->assertSame($batchB->id, $available[1]['itemBatchId']);
        $this->assertEquals(10.0, $available[0]['availableQty']);
        $this->assertEquals(5.0, $available[1]['availableQty']);

        $allocated = $service->autoAllocate([
            'stockItemId' => $stockId,
            'storageUnitId' => $unitId,
            'requiredQty' => 12,
            'voucherDate' => '2026-12-31',
        ]);
        $this->assertCount(2, $allocated);
        $this->assertEquals(10.0, $allocated[0]['allocatedQty']);
        $this->assertEquals(2.0, $allocated[1]['allocatedQty']);

        try {
            $service->autoAllocate(['stockItemId' => $stockId, 'storageUnitId' => $unitId, 'requiredQty' => 20, 'voucherDate' => '2026-12-31']);
            $this->fail('Expected insufficient stock.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('INSUFFICIENT_BATCH_STOCK', $e->getMessage());
        }

        $expiredIncluded = $service->availableBatches($stockId, $unitId, '2026-12-31', true);
        $this->assertCount(3, $expiredIncluded);
    }

    public function test_dynamic_pricing_and_buy_x_get_y_free_scheme(): void
    {
        $stockId = (string) Str::uuid();
        $this->insertStockItem($stockId, 'Soap Bar');
        $customer = AccountLedger::query()->create(['name' => 'Distributor One', 'code' => 'DIST-1', 'ledgerable_type' => 'distributor']);

        $priceList = PriceList::query()->create([
            'company_id' => $this->companyId,
            'name' => 'Distributor',
            'effective_from' => '2026-01-01',
            'is_active' => true,
        ]);
        PriceListItem::query()->create(['price_list_id' => $priceList->id, 'stock_item_id' => $stockId, 'min_qty' => 0, 'max_qty' => 9.9999, 'rate' => 100, 'discount_percent' => 0]);
        PriceListItem::query()->create(['price_list_id' => $priceList->id, 'stock_item_id' => $stockId, 'min_qty' => 10, 'max_qty' => null, 'rate' => 90, 'discount_percent' => 5]);

        $scheme = TradeScheme::query()->create([
            'company_id' => $this->companyId,
            'name' => 'Buy 10 Get 1 Free',
            'scheme_type' => 'BUY_X_GET_Y_FREE',
            'valid_from' => '2026-12-01',
            'valid_to' => '2026-12-31',
            'is_active' => true,
        ]);
        TradeSchemeRule::query()->create([
            'scheme_id' => $scheme->id,
            'trigger_item_id' => $stockId,
            'min_qty' => 10,
            'free_item_id' => $stockId,
            'free_qty' => 1,
        ]);

        PartyDistributionProfile::query()->create([
            'account_ledger_id' => $customer->id,
            'price_list_id' => $priceList->id,
            'credit_limit' => 0,
        ]);

        $result = app(PricingService::class)->calculateLine([
            'partyLedgerId' => $customer->id,
            'stockItemId' => $stockId,
            'billedQty' => 10,
            'voucherDate' => '2026-12-20',
        ]);

        $this->assertEquals(90.0, $result['rate']);
        $this->assertEquals(5.0, $result['discountPercent']);
        $this->assertEquals(45.0, $result['discountAmount']);
        $this->assertEquals(1.0, $result['freeQty']);
        $this->assertEquals(11.0, $result['actualQty']);
        $this->assertSame($scheme->id, $result['appliedSchemeId']);

        $small = app(PricingService::class)->calculateLine([
            'partyLedgerId' => $customer->id,
            'stockItemId' => $stockId,
            'billedQty' => 5,
            'voucherDate' => '2026-12-20',
        ]);
        $this->assertEquals(100.0, $small['rate']);
        $this->assertEquals(0.0, $small['freeQty']);
        $this->assertEquals(5.0, $small['actualQty']);
        $this->assertNull($small['appliedSchemeId']);
    }

    public function test_credit_limit_guard_and_admin_override(): void
    {
        $customer = AccountLedger::query()->create(['name' => 'Credit Customer', 'code' => 'CUS-CR', 'ledgerable_type' => 'customer']);
        PartyDistributionProfile::query()->create([
            'account_ledger_id' => $customer->id,
            'credit_limit' => 1000,
            'credit_days' => 0,
            'block_on_credit_exceed' => true,
        ]);

        $voucherId = $this->insertVoucher(null, '2026-12-01');
        DB::table('voucher_entries')->insert([
            'id' => (string) Str::uuid(),
            'voucher_id' => $voucherId,
            'entry_order' => 1,
            'account_ledger_id' => $customer->id,
            'debit' => 600,
            'credit' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $service = app(CreditControlService::class);
        $userCtx = new AuditContext('user-sales-1', $this->companyId, '127.0.0.1', 'phpunit', false);
        $adminCtx = new AuditContext('user-admin-1', $this->companyId, '127.0.0.1', 'phpunit', true);

        $ok = $service->check($customer->id, '2026-12-31', 300, false, $userCtx);
        $this->assertEquals(600.0, $ok['currentExposure']);
        $this->assertEquals(400.0, $ok['availableCredit']);

        try {
            $service->check($customer->id, '2026-12-31', 500, false, $userCtx);
            $this->fail('Expected credit limit exception.');
        } catch (CreditLimitExceededException $e) {
            $this->assertSame('CREDIT_LIMIT_EXCEEDED', $e->context['code']);
            $this->assertEquals(1000.0, $e->context['creditLimit']);
            $this->assertEquals(1100.0, $e->context['projectedExposure']);
        }

        try {
            $service->check($customer->id, '2026-12-31', 500, true, $userCtx);
            $this->fail('Non-admin override must fail.');
        } catch (CreditLimitExceededException $e) {
            $this->assertSame('CREDIT_LIMIT_EXCEEDED', $e->context['code']);
        }

        $overridden = $service->check($customer->id, '2026-12-31', 500, true, $adminCtx);
        $this->assertTrue($overridden['overridden']);
        $this->assertDatabaseHas('erp_audit_logs', ['module' => 'DISTRIBUTION', 'entity_type' => 'CREDIT_OVERRIDE', 'action' => 'CREDIT_OVERRIDE']);
    }

    public function test_order_to_delivery_fulfillment_tracking(): void
    {
        $stockId = (string) Str::uuid();
        $this->insertStockItem($stockId, 'Cooking Oil 1L');
        $customer = AccountLedger::query()->create(['name' => 'Order Customer', 'code' => 'CUS-ORD', 'ledgerable_type' => 'customer']);

        $provisioning = app(VoucherProvisioningService::class);
        $provisioning->ensureCategory('SALES_ORDER', 'Sales Order', 'ORDER', false, false, 'NONE', 'sales_order');
        $orderType = $provisioning->ensureVoucherType('SALES_ORDER', $this->companyId);
        $provisioning->ensureCategory('DELIVERY_NOTE', 'Delivery Note', 'INVENTORY', false, true, 'OUT', 'delivery_note');
        $dnType = $provisioning->ensureVoucherType('DELIVERY_NOTE', $this->companyId);

        $journalId = (string) Str::uuid();
        $orderVoucherId = $this->insertVoucher($orderType->id, '2026-12-01', ['stock_journal_id' => $journalId]);
        DB::table('stock_journals')->insert([
            'id' => $journalId,
            'journal_no' => 'SO-JRN-1',
            'journal_date' => '2026-12-01',
            'voucher_id' => $orderVoucherId,
            'type' => 'out',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('stock_journal_entries')->insert([
            'id' => (string) Str::uuid(),
            'stock_journal_id' => $journalId,
            'stock_item_id' => $stockId,
            'actual_quantity' => 10,
            'billing_quantity' => 10,
            'movement_type' => 'out',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('voucher_entries')->insert([
            'id' => (string) Str::uuid(),
            'voucher_id' => $orderVoucherId,
            'entry_order' => 1,
            'account_ledger_id' => $customer->id,
            'debit' => 1000,
            'credit' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $deliveryVoucherId = $this->insertVoucher($dnType->id, '2026-12-05');
        $service = app(FulfillmentService::class);

        $pending = $service->pending($customer->id, 'SALES_ORDER', $this->companyId);
        $this->assertCount(1, $pending);
        $this->assertEquals(10.0, $pending[0]['remainingQty']);

        $service->recordFulfillment($orderVoucherId, $deliveryVoucherId, [
            ['stockItemId' => $stockId, 'fulfilledQty' => 4],
        ], 'SALES_ORDER');

        $after = $service->pending($customer->id, 'SALES_ORDER', $this->companyId);
        $this->assertEquals(6.0, $after[0]['remainingQty']);
        $this->assertDatabaseHas('voucher_item_fulfillments', [
            'source_voucher_id' => $orderVoucherId,
            'target_voucher_id' => $deliveryVoucherId,
            'stock_item_id' => $stockId,
            'fulfilled_qty' => 4,
        ]);
        $this->assertDatabaseHas('voucher_references', [
            'voucher_id' => $deliveryVoucherId,
            'ref_voucher_id' => $orderVoucherId,
            'type' => 'SALES_ORDER',
        ]);
    }
}
