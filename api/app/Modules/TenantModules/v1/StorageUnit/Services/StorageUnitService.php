<?php

namespace App\Modules\TenantModules\v1\StorageUnit\Services;

use App\Modules\TenantModules\v1\StorageUnit\Contracts\StorageUnitServiceInterface;
use App\Modules\TenantModules\v1\StorageUnit\Models\StorageUnit;
use Illuminate\Database\Eloquent\Collection;

class StorageUnitService implements StorageUnitServiceInterface
{
    protected $resource = ['parent', 'capacity_unit', 'address'];

    public function getAll(): Collection
    {
        return StorageUnit::with($this->resource)->get();
    }

    public function getById(string $id): ?StorageUnit
    {
        return StorageUnit::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): StorageUnit
    {
        return StorageUnit::create($data);
    }

    public function update(array $data, string $id): StorageUnit
    {
        $record = StorageUnit::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = StorageUnit::findOrFail($id);

        return $record->delete();
    }
}
