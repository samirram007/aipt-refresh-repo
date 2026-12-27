<?php

namespace App\Modules\TenantModules\v1\VoucherConfig\Services;

use App\Modules\TenantModules\v1\VoucherConfig\Models\VoucherConfigurationAuditLog;
use App\Modules\TenantModules\v1\VoucherConfig\Models\VoucherTypeOverride;
use App\Modules\TenantModules\v1\VoucherType\Models\VoucherType;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Company customization is stored in voucher_type_overrides. The global
 * system voucher type is never mutated by a company.
 */
class VoucherTypeCustomizationService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function customize(VoucherType $voucherType, ?string $companyId, array $data, ?string $userId = null): VoucherTypeOverride
    {
        if ($voucherType->origin === 'company' && $voucherType->company_id !== $companyId) {
            throw new InvalidArgumentException('This voucher type belongs to another company.');
        }

        $override = VoucherTypeOverride::query()->updateOrCreate(
            [
                'voucher_type_id' => $voucherType->id,
                'company_id' => $companyId,
            ],
            [
                'name' => (string) ($data['name'] ?? $voucherType->name),
                'code' => $data['code'] ?? $voucherType->code,
                'description' => $data['description'] ?? $voucherType->description,
                'settings' => $data['settings'] ?? null,
                'status' => $data['status'] ?? 'active',
            ],
        );

        VoucherConfigurationAuditLog::query()->create([
            'action' => 'voucher_type_customized',
            'user_id' => $userId,
            'changes' => ['voucher_type_id' => $voucherType->id, 'override_id' => $override->id],
            'created_at' => now(),
        ]);

        return $override->fresh();
    }

    /**
     * Create a company-owned voucher type based on an existing type.
     *
     * @param  array<string, mixed>  $data
     */
    public function clone(VoucherType $base, ?string $companyId, array $data, ?string $userId = null): VoucherType
    {
        $name = (string) ($data['name'] ?? $base->name.' Custom');

        if (VoucherType::query()->where('name', $name)->exists()) {
            $name .= ' '.Str::upper(Str::random(4));
        }

        $code = (string) ($data['code'] ?? Str::upper(Str::slug($name, '_')));
        $code = substr($code, 0, 40);

        if (VoucherType::query()->where('code', $code)->exists()) {
            $code .= '_'.Str::upper(Str::random(3));
        }

        $type = VoucherType::query()->create([
            'name' => $name,
            'code' => $code,
            'print_name' => $data['print_name'] ?? $name,
            'description' => $data['description'] ?? $base->description,
            'voucher_category_id' => $data['voucher_category_id'] ?? $base->voucher_category_id,
            'parent_id' => $base->id,
            'base_voucher_type_id' => $base->id,
            'company_id' => $companyId,
            'origin' => 'company',
            'classification_group_id' => $data['classification_group_id'] ?? $base->classification_group_id,
            'capabilities' => $data['capabilities'] ?? $base->capabilities,
            'is_financial' => $base->is_financial,
            'is_effecting' => $base->is_effecting,
            'is_hidden' => false,
            'is_system' => false,
            'status' => 'active',
        ]);

        VoucherConfigurationAuditLog::query()->create([
            'action' => 'voucher_type_cloned',
            'user_id' => $userId,
            'changes' => ['base_voucher_type_id' => $base->id, 'voucher_type_id' => $type->id],
            'created_at' => now(),
        ]);

        return $type;
    }

    public function disableForCompany(VoucherType $voucherType, ?string $companyId, ?string $userId = null): VoucherTypeOverride
    {
        return $this->customize($voucherType, $companyId, ['status' => 'inactive'], $userId);
    }
}
