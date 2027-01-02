<?php

namespace App\Modules\BaseModules\v1\VoucherConfig\Services;

use App\Modules\BaseModules\v1\VoucherConfig\Contracts\VoucherConfigServiceInterface;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherClass;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherClassVersion;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherConfigurationAuditLog;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherNumberingPolicy;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherNumberingSeries;
use App\Modules\BaseModules\v1\VoucherType\Models\VoucherType;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class VoucherClassService implements VoucherConfigServiceInterface
{
    public function __construct(private VoucherTypeCustomizationService $types) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(VoucherType $voucherType, ?string $companyId, array $data, ?string $userId = null): VoucherClass
    {
        $code = strtoupper(trim((string) ($data['code'] ?? '')));

        if ($code === '') {
            throw new InvalidArgumentException('Voucher class code is required.');
        }

        $existing = VoucherClass::query()
            ->where('voucher_type_id', $voucherType->id)
            ->where('company_id', $companyId)
            ->where('code', $code)
            ->exists();

        if ($existing) {
            throw new InvalidArgumentException('This voucher class code already exists for the voucher type.');
        }

        return DB::transaction(function () use ($voucherType, $companyId, $data, $code, $userId) {
            $isDefault = (bool) ($data['is_default'] ?? false);

            if ($isDefault) {
                $this->clearDefault($voucherType->id, $companyId);
            }

            $class = VoucherClass::query()->create([
                'company_id' => $companyId,
                'voucher_type_id' => $voucherType->id,
                'name' => (string) $data['name'],
                'code' => $code,
                'description' => $data['description'] ?? null,
                'is_default' => $isDefault,
                'status' => $data['status'] ?? 'active',
                'capabilities' => $data['capabilities'] ?? $voucherType->capabilities,
            ]);

            if ($isDefault) {
                $voucherType->update(['default_class_id' => $class->id]);
            }

            VoucherConfigurationAuditLog::query()->create([
                'voucher_class_id' => $class->id,
                'action' => 'class_created',
                'user_id' => $userId,
                'created_at' => now(),
            ]);

            return $class;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(VoucherClass $class, array $data, ?string $userId = null): VoucherClass
    {
        return DB::transaction(function () use ($class, $data, $userId) {
            foreach (['name', 'description', 'status'] as $field) {
                if (array_key_exists($field, $data)) {
                    $class->{$field} = $data[$field];
                }
            }

            if (! empty($data['is_default'])) {
                $this->clearDefault($class->voucher_type_id, $class->company_id);
                $class->is_default = true;
                $class->voucherType()->update(['default_class_id' => $class->id]);
            }

            $class->save();

            VoucherConfigurationAuditLog::query()->create([
                'voucher_class_id' => $class->id,
                'action' => 'class_updated',
                'user_id' => $userId,
                'created_at' => now(),
            ]);

            return $class->fresh();
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function clone(VoucherClass $class, array $data, ?string $userId = null): VoucherClass
    {
        $clone = $this->create($class->voucherType, $class->company_id, [
            'name' => $data['name'] ?? $class->name.' Copy',
            'code' => $data['code'] ?? $class->code.'_COPY',
            'description' => $data['description'] ?? $class->description,
            'is_default' => false,
            'status' => 'active',
            'capabilities' => $class->capabilities,
        ], $userId);

        $version = VoucherClassVersion::query()
            ->where('voucher_class_id', $class->id)
            ->where('status', VoucherClassVersion::STATUS_PUBLISHED)
            ->orderByDesc('version')
            ->first();

        if ($version) {
            VoucherClassVersion::query()->create([
                'voucher_class_id' => $clone->id,
                'version' => 1,
                'status' => VoucherClassVersion::STATUS_DRAFT,
                'configuration' => $version->configuration,
                'created_by' => $userId,
            ]);
        }

        $policy = VoucherNumberingPolicy::query()->where('voucher_class_id', $class->id)->first();

        if ($policy) {
            VoucherNumberingPolicy::query()->create(array_merge(
                $policy->only(['numbering_method', 'reset_frequency', 'allow_manual_override', 'allow_backdated_entry', 'allocation_stage', 'gap_policy', 'duplicate_policy', 'numbering_scope', 'status']),
                ['voucher_class_id' => $clone->id, 'default_series_id' => null],
            ));
        }

        foreach (VoucherNumberingSeries::query()->where('voucher_class_id', $class->id)->get() as $series) {
            VoucherNumberingSeries::query()->create(array_merge(
                $series->only(['series_code', 'prefix', 'suffix', 'starting_number', 'minimum_digits', 'reset_frequency', 'branch_id', 'fiscal_year_id', 'active_from', 'active_to', 'priority', 'is_default', 'status']),
                ['voucher_class_id' => $clone->id],
            ));
        }

        return $clone->fresh();
    }

    public function setDefault(VoucherClass $class, ?string $userId = null): VoucherClass
    {
        return $this->update($class, ['is_default' => true], $userId);
    }

    public function defaultClassFor(VoucherType $voucherType, ?string $companyId = null): ?VoucherClass
    {
        return VoucherClass::query()
            ->where('voucher_type_id', $voucherType->id)
            ->when($companyId, fn ($query) => $query->where('company_id', $companyId))
            ->where('status', 'active')
            ->orderByDesc('is_default')
            ->orderBy('created_at')
            ->first();
    }

    public function delete(VoucherClass $class, ?string $userId = null): bool
    {
        return DB::transaction(function () use ($class, $userId) {
            if ($class->is_default) {
                $class->voucherType()->update(['default_class_id' => null]);
            }

            VoucherClassVersion::query()->where('voucher_class_id', $class->id)->delete();
            VoucherNumberingSeries::query()->where('voucher_class_id', $class->id)->delete();
            VoucherNumberingPolicy::query()->where('voucher_class_id', $class->id)->delete();
            VoucherConfigurationAuditLog::query()->where('voucher_class_id', $class->id)->delete();

            VoucherConfigurationAuditLog::query()->create([
                'voucher_class_id' => $class->id,
                'action' => 'class_deleted',
                'user_id' => $userId,
                'created_at' => now(),
            ]);

            return (bool) $class->delete();
        });
    }

    private function clearDefault(string $voucherTypeId, ?string $companyId): void
    {
        VoucherClass::query()
            ->where('voucher_type_id', $voucherTypeId)
            ->when($companyId, fn ($query) => $query->where('company_id', $companyId))
            ->where('is_default', true)
            ->update(['is_default' => false]);
    }
}
