<?php

namespace Tests\Feature;

use App\Modules\BaseModules\v1\VoucherCategory\Models\VoucherCategory;
use App\Modules\BaseModules\v1\VoucherConfig\Services\VoucherClassService;
use App\Modules\BaseModules\v1\VoucherType\Contracts\VoucherTypeServiceInterface;
use App\Modules\BaseModules\v1\VoucherType\Models\VoucherType;
use App\Modules\TransactionModules\v1\Voucher\Contracts\VoucherServiceInterface;
use App\Modules\TransactionModules\v1\Voucher\Models\Voucher;
use App\Modules\TransactionModules\v1\VoucherEntry\Contracts\VoucherEntryServiceInterface;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Tests\TestCase;

class VoucherTypeEntryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Artisan::call('migrate', ['--database' => 'company', '--path' => 'database/module_migrations/master', '--force' => true]);
        Artisan::call('migrate', ['--database' => 'company', '--path' => 'database/module_migrations/fiscal', '--force' => true]);
        config(['database.default' => 'company']);
    }

    private function makeCategory(): VoucherCategory
    {
        return VoucherCategory::query()->create([
            'name' => 'Accounting '.Str::random(4),
            'code' => 'AC'.Str::upper(Str::random(5)),
            'status' => 'active',
        ]);
    }

    private function makeLedger(string $name = 'Ledger'): string
    {
        $id = (string) Str::uuid();
        DB::table('account_ledgers')->insert([
            'id' => $id,
            'name' => $name.' '.Str::random(4),
            'code' => 'L'.Str::upper(Str::random(5)),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $id;
    }

    /**
     * @return array{0: Voucher, 1: string, 2: string}
     */
    private function makeVoucher(): array
    {
        $category = $this->makeCategory();
        $type = app(VoucherTypeServiceInterface::class)->store([
            'name' => 'Payment '.Str::random(4),
            'voucher_category_id' => $category->id,
            'is_financial' => true,
        ]);

        $debitLedger = $this->makeLedger('Debit');
        $creditLedger = $this->makeLedger('Credit');

        $voucher = app(VoucherServiceInterface::class)->store([
            'voucher_type_id' => $type->id,
            'voucher_date' => '2026-12-31',
            'company_id' => (string) Str::uuid(),
            'status' => 'draft',
            'effects_account' => true,
            'voucher_entries' => [
                ['account_ledger_id' => $debitLedger, 'debit' => 1000, 'credit' => 0],
                ['account_ledger_id' => $creditLedger, 'debit' => 0, 'credit' => 1000],
            ],
        ]);

        return [$voucher, $debitLedger, $creditLedger];
    }

    public function test_voucher_type_store_normalizes_code_and_status(): void
    {
        $category = $this->makeCategory();
        $service = app(VoucherTypeServiceInterface::class);

        $type = $service->store([
            'name' => 'Sales Invoice',
            'voucher_category_id' => $category->id,
            'capabilities' => 'accounting, tax',
            'settings' => '{"print": true}',
        ]);

        $this->assertSame('SALES_INVOICE', $type->code);
        $this->assertSame('active', $type->status);
        $this->assertTrue($type->is_active);
        $this->assertSame(['accounting', 'tax'], $type->capabilities);
        $this->assertSame(['print' => true], $type->settings);

        $this->expectException(ValidationException::class);
        $service->store([
            'name' => 'Second Sales',
            'code' => 'sales_invoice',
            'voucher_category_id' => $category->id,
        ]);
    }

    public function test_voucher_type_guards_system_code_and_parent_cycles(): void
    {
        $category = $this->makeCategory();
        $service = app(VoucherTypeServiceInterface::class);

        $parent = $service->store([
            'name' => 'Parent '.Str::random(4),
            'voucher_category_id' => $category->id,
            'is_system' => true,
        ]);
        $child = $service->store([
            'name' => 'Child '.Str::random(4),
            'voucher_category_id' => $category->id,
            'parent_id' => $parent->id,
        ]);

        $this->expectException(ValidationException::class);
        $service->update(['code' => 'OTHER_CODE'], $parent->id);
    }

    public function test_voucher_type_rejects_parent_cycles(): void
    {
        $category = $this->makeCategory();
        $service = app(VoucherTypeServiceInterface::class);

        $parent = $service->store(['name' => 'Parent '.Str::random(4), 'voucher_category_id' => $category->id]);
        $child = $service->store([
            'name' => 'Child '.Str::random(4),
            'voucher_category_id' => $category->id,
            'parent_id' => $parent->id,
        ]);

        $this->expectException(ValidationException::class);
        $service->update(['parent_id' => $child->id], $parent->id);
    }

    public function test_voucher_type_delete_guards(): void
    {
        $category = $this->makeCategory();
        $service = app(VoucherTypeServiceInterface::class);

        $system = $service->store([
            'name' => 'System '.Str::random(4),
            'voucher_category_id' => $category->id,
            'is_system' => true,
        ]);

        try {
            $service->delete($system->id);
            $this->fail('System voucher type was deleted.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('voucher_type', $exception->errors());
        }

        [$voucher] = $this->makeVoucher();
        $typeInUse = VoucherType::query()->findOrFail($voucher->voucher_type_id);
        $typeInUse->update(['is_system' => false]);

        try {
            $service->delete($typeInUse->id);
            $this->fail('Voucher type in use was deleted.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('voucher_type', $exception->errors());
        }

        $unused = $service->store(['name' => 'Unused '.Str::random(4), 'voucher_category_id' => $category->id]);
        $this->assertTrue($service->delete($unused->id));
    }

    public function test_voucher_type_default_class_must_belong_to_type(): void
    {
        $category = $this->makeCategory();
        $service = app(VoucherTypeServiceInterface::class);
        $classService = app(VoucherClassService::class);

        $typeA = $service->store(['name' => 'Type A '.Str::random(4), 'voucher_category_id' => $category->id]);
        $typeB = $service->store(['name' => 'Type B '.Str::random(4), 'voucher_category_id' => $category->id]);

        $classB = $classService->create($typeB, null, ['name' => 'Class B', 'code' => 'CLB'.Str::random(3)]);

        $this->expectException(ValidationException::class);
        $service->update(['default_class_id' => $classB->id], $typeA->id);
    }

    public function test_voucher_entry_rules_balance_and_purge(): void
    {
        [$voucher, $debitLedger] = $this->makeVoucher();
        $service = app(VoucherEntryServiceInterface::class);

        $balance = $service->getVoucherBalance($voucher->id);
        $this->assertTrue($balance['balanced']);
        $this->assertSame(2, $balance['entryCount']);
        $this->assertEquals(1000.0, $balance['debitTotal']);
        $this->assertEquals(1000.0, $balance['creditTotal']);
        $this->assertEquals(0.0, $balance['difference']);

        $entry = $service->store([
            'voucher_id' => $voucher->id,
            'account_ledger_id' => $debitLedger,
            'debit' => 250,
        ]);
        $this->assertSame(3, $entry->entry_order);
        $this->assertEquals('250.00', $entry->debit);

        foreach ([
            ['debit' => 100, 'credit' => 100],
            ['debit' => 0, 'credit' => 0],
            ['debit' => -10, 'credit' => 0],
        ] as $invalid) {
            try {
                $service->store([
                    'voucher_id' => $voucher->id,
                    'account_ledger_id' => $debitLedger,
                    ...$invalid,
                ]);
                $this->fail('Invalid entry amount was accepted.');
            } catch (ValidationException $exception) {
                $this->assertArrayHasKey('debit', $exception->errors());
            }
        }

        $updated = $service->update(['remarks' => 'Updated remark'], $entry->id);
        $this->assertSame('Updated remark', $updated->remarks);
        $this->assertEquals('250.00', $updated->debit);

        try {
            $service->update(['debit' => 500, 'credit' => 100], $entry->id);
            $this->fail('Entry with both debit and credit was accepted.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('debit', $exception->errors());
        }

        $this->assertTrue($service->delete($entry->id));
        $this->assertDatabaseHas('voucher_entry_purges', [
            'voucher_id' => $voucher->id,
            'voucher_entry_id' => $entry->id,
        ]);
    }

    public function test_voucher_entry_guards_cancelled_voucher(): void
    {
        [$voucher, $debitLedger] = $this->makeVoucher();
        DB::table('vouchers')->where('id', $voucher->id)->update(['status' => 'cancelled']);

        $this->expectException(ValidationException::class);
        app(VoucherEntryServiceInterface::class)->store([
            'voucher_id' => $voucher->id,
            'account_ledger_id' => $debitLedger,
            'debit' => 50,
        ]);
    }

    public function test_voucher_update_rejects_unbalanced_entries_and_rolls_back(): void
    {
        [$voucher, $debitLedger] = $this->makeVoucher();
        $voucherService = app(VoucherServiceInterface::class);
        $entry = DB::table('voucher_entries')->where('voucher_id', $voucher->id)->orderBy('entry_order')->first();

        try {
            $voucherService->update([
                'voucher_entries' => [[
                    'id' => $entry->id,
                    'account_ledger_id' => $debitLedger,
                    'debit' => 2000,
                    'credit' => 0,
                ]],
            ], $voucher->id);
            $this->fail('Unbalanced voucher update was accepted.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('must match', $exception->getMessage());
        }

        $this->assertEquals(1000.0, round((float) DB::table('voucher_entries')->where('voucher_id', $voucher->id)->sum('debit'), 2));

        $balanced = $voucherService->update([
            'voucher_entries' => [[
                'id' => $entry->id,
                'account_ledger_id' => $debitLedger,
                'debit' => 1000,
                'credit' => 0,
                'remarks' => 'Balanced edit',
            ]],
        ], $voucher->id);

        $this->assertNotNull($balanced->id);
        $this->assertTrue(app(VoucherEntryServiceInterface::class)->getVoucherBalance($voucher->id)['balanced']);
    }
}
