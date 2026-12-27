<?php

namespace App\Modules\TenantModules\v1\VoucherClassification\Services;

use App\Modules\TenantModules\v1\VoucherClassification\Contracts\VoucherClassificationServiceInterface;
use App\Modules\TenantModules\v1\VoucherClassification\Models\VoucherClassification;
use Illuminate\Database\Eloquent\Collection;

class VoucherClassificationService implements VoucherClassificationServiceInterface
{
    protected $resource = ['voucher_type'];

    public function getAll(): Collection
    {
        return VoucherClassification::with($this->resource)->get();
    }

    public function getById(string $id): ?VoucherClassification
    {
        return VoucherClassification::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): VoucherClassification
    {
        return VoucherClassification::create($data);
    }

    public function update(array $data, string $id): VoucherClassification
    {
        $record = VoucherClassification::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = VoucherClassification::findOrFail($id);

        return $record->delete();
    }
}
