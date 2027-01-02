<?php

namespace Tests\Feature;

use App\Modules\BaseModules\v1\VoucherCategory\Models\VoucherCategory;
use App\Modules\BaseModules\v1\VoucherType\Models\VoucherType;
use App\Modules\TransactionModules\v1\Voucher\Contracts\VoucherServiceInterface;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class StockDocumentsTest extends TestCase
{
    private string $companyId;

    private string $fiscalYearId;

    private string $itemId;

    private string $unitId;

    protected function setUp(): void
    {
        parent::setUp();

        Artisan::call('migrate', ['--database' => 'company', '--path' => 'database/module_migrations/master', '--force' => true]);
        Artisan::call('migrate', ['--database' => 'company', '--path' => 'database/module_migrations/fiscal', '--force' => true]);
        config(['database.default' => 'company']);

        $this->companyId = (string) Str::uuid();
        $this->fiscalYearId = (string) Str::uuid();
        $this->itemId = (string) Str::uuid();
        $this->unitId = (string) Str::uuid();

        DB::table('fiscal_years')->insert([
            'id' => $this->fiscalYearId,
            'company_id' => $this->companyId,
            'name' => 'FY 2026',
            'start_date' => '2026-04-01',
            'end_date' => '2027-03-31',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('storage_units')->insert([
            'id' => $this->unitId,
            'name' => 'Main Warehouse',
            'code' => 'MAIN',
            'storage_unit_type' => 'WAREHOUSE',
            'storage_unit_category' => 'PHYSICAL',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('stock_items')->insert([
            'id' => $this->itemId,
            'name' => 'Cement Bag',
            'code' => 'CEM-1',
            'storage_unit_id' => $this->unitId,
            'type_of_supply' => 'goods',
            'is_maintain_batch' => false,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function makeType(string $name, string $code, bool $financial = false): VoucherType
    {
        $category = VoucherCategory::query()->create([
            'name' => $name.' Category',
            'code' => 'C'.Str::upper(Str::random(5)),
            'affects_inventory' => true,
            'affects_accounting' => $financial,
        ]);

        DB::table('voucher_types')->insert([
            'id' => (string) Str::uuid(),
            'name' => $name,
            'code' => $code,
            'voucher_category_id' => $category->id,
            'is_financial' => $financial,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return VoucherType::query()->where('code', $code)->firstOrFail();
    }

    private function payload(VoucherType $type, array $entries, ?string $date = null): array
    {
        return [
            'voucher_date' => $date ?? '2026-05-10',
            'voucher_type_id' => $type->id,
            'fiscal_year_id' => $this->fiscalYearId,
            'company_id' => $this->companyId,
            'status' => 'draft',
            'remarks' => 'Test '.$type->name,
            'stock_journal' => [
                'journal_date' => $date ?? '2026-05-10',
                'stock_journal_entries' => $entries,
            ],
        ];
    }

    private function entry(string $movement, float $qty = 10, float $rate = 50): array
    {
        return [
            'stock_item_id' => $this->itemId,
            'storage_unit_id' => $this->unitId,
            'movement_type' => $movement,
            'actual_quantity' => $qty,
            'billing_quantity' => $qty,
            'rate' => $rate,
            'amount' => $qty * $rate,
            'stock_journal_storage_unit_entries' => [[
                'storage_unit_id' => $this->unitId,
                'movement_type' => $movement,
                'actual_quantity' => $qty,
                'billing_quantity' => $qty,
                'rate' => $rate,
                'amount' => $qty * $rate,
            ]],
        ];
    }

    public function test_delivery_note_creates_outward_stock_movement(): void
    {
        $type = $this->makeType('Delivery Note', 'DLNT');
        $voucher = app(VoucherServiceInterface::class)->store($this->payload($type, [$this->entry('in')]));

        $this->assertSame('delivery_note', $voucher->module);
        $this->assertSame('out', $voucher->fresh('stock_journal')->stock_journal->type);

        $entry = DB::table('stock_journal_storage_unit_entries')->where('storage_unit_id', $this->unitId)->first();
        $this->assertSame('out', $entry->movement_type);
        $this->assertEquals(10, $entry->actual_quantity);
    }

    public function test_receipt_note_creates_inward_stock_movement(): void
    {
        $type = $this->makeType('Receipt Note', 'RCNT');
        $voucher = app(VoucherServiceInterface::class)->store($this->payload($type, [$this->entry('out')]));

        $this->assertSame('receipt_note', $voucher->module);
        $this->assertSame('in', DB::table('stock_journals')->where('id', $voucher->fresh('stock_journal')->stock_journal_id)->value('type'));
        $this->assertSame('in', DB::table('stock_journal_storage_unit_entries')->value('movement_type'));
    }

    public function test_opening_stock_forces_fiscal_start_date_and_allows_only_one(): void
    {
        $type = $this->makeType('Opening Stock', 'OPNSK');
        $service = app(VoucherServiceInterface::class);
        $voucher = $service->store($this->payload($type, [$this->entry('out')], '2026-08-15'));

        $this->assertSame('opening_stock', $voucher->module);
        $this->assertSame('2026-04-01', $voucher->voucher_date->toDateString());
        $this->assertSame('OPNSK', DB::table('stock_journals')->where('id', $voucher->stock_journal_id)->value('type'));

        $this->expectException(ValidationException::class);
        $service->store($this->payload($type, [$this->entry('in')], '2026-08-15'));
    }

    public function test_conversion_journal_requires_in_and_out_entries(): void
    {
        $type = $this->makeType('Conversion Journal', 'CONV', true);
        $service = app(VoucherServiceInterface::class);

        try {
            $service->store($this->payload($type, [$this->entry('in')]));
            $this->fail('Expected validation exception for a one-sided conversion journal.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('stock_journal.stock_journal_entries', $e->errors());
        }

        $voucher = $service->store($this->payload($type, [
            $this->entry('out', 4, 100),
            $this->entry('in', 2, 180),
        ]));
        $this->assertSame('conversion_journal', $voucher->module);
        $this->assertSame('conv', DB::table('stock_journals')->where('id', $voucher->stock_journal_id)->value('type'));
        $this->assertSame(2, DB::table('stock_journal_storage_unit_entries')->count());
    }

    public function test_stock_movements_lists_movements(): void
    {
        $type = $this->makeType('Receipt Note', 'RCNT');
        $service = app(VoucherServiceInterface::class);
        $voucher = $service->store($this->payload($type, [$this->entry('out')]));

        $movements = $service->stockMovements(['voucher_code' => 'RCNT']);
        $this->assertCount(1, $movements);
        $this->assertSame($voucher->voucher_no, $movements[0]['voucherNo']);
        $this->assertSame('in', $movements[0]['movementType']);
        $this->assertEquals(10, $movements[0]['actualQuantity']);
    }
}
