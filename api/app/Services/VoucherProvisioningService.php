<?php

namespace App\Services;

use App\Modules\BaseModules\v1\VoucherCategory\Models\VoucherCategory;
use App\Modules\BaseModules\v1\VoucherType\Models\VoucherType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VoucherProvisioningService
{
    public function ensureCategory(
        string $code,
        string $name,
        string $domain = 'ACCOUNTING',
        bool $affectsAccounting = true,
        bool $affectsInventory = false,
        string $stockMovement = 'NONE',
        ?string $formRoute = null,
    ): VoucherCategory {
        $category = VoucherCategory::query()->where('code', $code)->first();
        if ($category) {
            return $category;
        }

        $data = [
            'name' => $name,
            'code' => $code,
            'description' => $name,
            'module_link' => strtolower($formRoute ?? $code),
            'status' => 'active',
            'domain' => $domain,
            'affects_accounting' => $affectsAccounting,
            'affects_inventory' => $affectsInventory,
            'default_stock_movement' => $stockMovement,
            'default_form_route' => $formRoute,
            'is_system_locked' => true,
        ];

        $id = (string) Str::uuid7();
        DB::table('voucher_categories')->insert(array_merge($data, [
            'id' => $id,
            'created_at' => now(),
            'updated_at' => now(),
        ]));

        return VoucherCategory::query()->findOrFail($id);
    }

    public function ensureVoucherType(string $categoryCode, ?string $companyId = null, ?string $name = null): VoucherType
    {
        $category = VoucherCategory::query()->where('code', $categoryCode)->firstOrFail();
        $type = VoucherType::query()
            ->where('voucher_category_id', $category->id)
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->first();

        if ($type) {
            return $type;
        }

        $typeName = $name ?? $category->name;
        if (VoucherType::query()->where('name', $typeName)->exists()) {
            $typeName .= ' '.($companyId ? substr((string) $companyId, 0, 6) : Str::upper(Str::random(4)));
        }

        $typeCode = strtoupper($category->code);
        if (VoucherType::query()->where('code', $typeCode)->exists()) {
            $typeCode .= '-'.Str::upper(Str::random(3));
        }

        $type = VoucherType::query()->create([
            'company_id' => $companyId,
            'name' => $typeName,
            'code' => $typeCode,
            'alias' => $category->code,
            'voucher_category_id' => $category->id,
            'category_id' => $category->id,
            'is_financial' => (bool) ($category->affects_accounting ?? true),
            'is_effecting' => true,
            'is_system' => true,
            'status' => 'active',
            'numbering_mode' => 'OWN_SERIES',
            'numbering_method' => 'AUTOMATIC',
            'is_active' => true,
        ]);

        $hasNo = DB::table('voucher_nos')->where('voucher_type_id', $type->id)->exists();
        if (! $hasNo) {
            DB::table('voucher_nos')->insert([
                'id' => (string) Str::uuid7(),
                'company_id' => $companyId,
                'voucher_type_id' => $type->id,
                'effective_from' => now()->startOfYear()->toDateString(),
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

        return $type;
    }
}
