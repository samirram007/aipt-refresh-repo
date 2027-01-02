<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VoucherSeedService
{
    public static function categories(): array
    {
        return [
            ['code' => 'SALES', 'name' => 'Sales', 'domain' => 'ACCOUNTING_INVENTORY', 'affects_accounting' => true, 'affects_inventory' => true, 'default_stock_movement' => 'OUT', 'default_form_route' => 'sales'],
            ['code' => 'PURCHASE', 'name' => 'Purchase', 'domain' => 'ACCOUNTING_INVENTORY', 'affects_accounting' => true, 'affects_inventory' => true, 'default_stock_movement' => 'IN', 'default_form_route' => 'purchase'],
            ['code' => 'CREDIT_NOTE', 'name' => 'Credit Note', 'domain' => 'ACCOUNTING_INVENTORY', 'affects_accounting' => true, 'affects_inventory' => true, 'default_stock_movement' => 'IN', 'default_form_route' => 'credit_note'],
            ['code' => 'DEBIT_NOTE', 'name' => 'Debit Note', 'domain' => 'ACCOUNTING_INVENTORY', 'affects_accounting' => true, 'affects_inventory' => true, 'default_stock_movement' => 'OUT', 'default_form_route' => 'debit_note'],
            ['code' => 'DELIVERY_NOTE', 'name' => 'Delivery Note', 'domain' => 'INVENTORY', 'affects_accounting' => false, 'affects_inventory' => true, 'default_stock_movement' => 'OUT', 'default_form_route' => 'delivery_note'],
            ['code' => 'RECEIPT_NOTE', 'name' => 'Receipt Note', 'domain' => 'INVENTORY', 'affects_accounting' => false, 'affects_inventory' => true, 'default_stock_movement' => 'IN', 'default_form_route' => 'receipt_note'],
            ['code' => 'STOCK_JOURNAL', 'name' => 'Stock Journal', 'domain' => 'INVENTORY', 'affects_accounting' => false, 'affects_inventory' => true, 'default_stock_movement' => 'BOTH', 'default_form_route' => 'stock_journal'],
            ['code' => 'RECEIPT', 'name' => 'Receipt', 'domain' => 'ACCOUNTING', 'affects_accounting' => true, 'affects_inventory' => false, 'default_stock_movement' => 'NONE', 'default_form_route' => 'receipt'],
            ['code' => 'PAYMENT', 'name' => 'Payment', 'domain' => 'ACCOUNTING', 'affects_accounting' => true, 'affects_inventory' => false, 'default_stock_movement' => 'NONE', 'default_form_route' => 'payment'],
            ['code' => 'PAYROLL', 'name' => 'Payroll', 'domain' => 'ACCOUNTING', 'affects_accounting' => true, 'affects_inventory' => false, 'default_stock_movement' => 'NONE', 'default_form_route' => 'payroll'],
            ['code' => 'SALES_ORDER', 'name' => 'Sales Order', 'domain' => 'ORDER', 'affects_accounting' => false, 'affects_inventory' => false, 'default_stock_movement' => 'NONE', 'default_form_route' => 'sales_order'],
            ['code' => 'CONTRA', 'name' => 'Contra', 'domain' => 'ACCOUNTING', 'affects_accounting' => true, 'affects_inventory' => false, 'default_stock_movement' => 'NONE', 'default_form_route' => 'contra'],
            ['code' => 'JOURNAL', 'name' => 'Journal', 'domain' => 'ACCOUNTING', 'affects_accounting' => true, 'affects_inventory' => false, 'default_stock_movement' => 'NONE', 'default_form_route' => 'journal'],
        ];
    }

    public function seedCategories(): void
    {
        foreach (self::categories() as $category) {
            $existing = DB::table('voucher_categories')->where('code', $category['code'])->first();
            if ($existing) {
                DB::table('voucher_categories')->where('id', $existing->id)->update(array_merge($category, [
                    'is_system_locked' => true,
                    'updated_at' => now(),
                ]));
            } else {
                DB::table('voucher_categories')->insert(array_merge($category, [
                    'id' => (string) Str::uuid7(),
                    'is_system_locked' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }
        }
    }

    public function seedCompanyDefaults($companyId = null): void
    {
        $this->seedCategories();

        $categories = DB::table('voucher_categories')->get();

        foreach ($categories as $category) {
            $exists = DB::table('voucher_types')
                ->where('company_id', $companyId)
                ->where('name', $category->name)
                ->first();

            if (! $exists) {
                $typeId = (string) Str::uuid7();
                DB::table('voucher_types')->insert([
                    'id' => $typeId,
                    'company_id' => $companyId,
                    'category_id' => $category->id,
                    'voucher_category_id' => $category->id,
                    'name' => $category->name,
                    'alias' => $category->code,
                    'numbering_mode' => 'OWN_SERIES',
                    'numbering_method' => 'AUTOMATIC',
                    'print_after_save' => false,
                    'is_system_default' => true,
                    'is_active' => true,
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $typeId = $exists->id;
            }

            $hasNo = DB::table('voucher_nos')->where('voucher_type_id', $typeId)->exists();
            if (! $hasNo) {
                DB::table('voucher_nos')->insert([
                    'id' => (string) Str::uuid7(),
                    'company_id' => $companyId,
                    'voucher_type_id' => $typeId,
                    'effective_from' => now()->toDateString(),
                    'format_pattern' => '{PREFIX}{FY_SHORT}/{SEQ}',
                    'prefix' => strtoupper(substr((string) $category->code, 0, 2)).'-',
                    'suffix' => '',
                    'starting_number' => 1,
                    'zero_padding' => 4,
                    'reset_period' => 'YEARLY',
                    'is_branch_wise' => false,
                    'prevent_duplicates' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function run($companyId = null): void
    {
        if ($companyId) {
            $this->seedCompanyDefaults($companyId);
        } else {
            $this->seedCategories();
        }
    }
}
