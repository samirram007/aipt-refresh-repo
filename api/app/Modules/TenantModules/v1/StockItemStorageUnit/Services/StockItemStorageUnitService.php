<?php

namespace App\Modules\TenantModules\v1\StockItemStorageUnit\Services;

use App\Modules\TenantModules\v1\StockItemStorageUnit\Contracts\StockItemStorageUnitServiceInterface;
use App\Modules\TenantModules\v1\StockItemStorageUnit\Models\StockItemStorageUnit;
use Illuminate\Database\Eloquent\Collection;

class StockItemStorageUnitService implements StockItemStorageUnitServiceInterface
{
    protected $resource = [];

    public function getAll(): Collection
    {
        return StockItemStorageUnit::with($this->resource)->get();
    }

    public function getById(string $id): ?StockItemStorageUnit
    {
        return StockItemStorageUnit::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): StockItemStorageUnit
    {
        return StockItemStorageUnit::create($data);
    }

    public function update(array $data, string $id): StockItemStorageUnit
    {
        $record = StockItemStorageUnit::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = StockItemStorageUnit::findOrFail($id);

        return $record->delete();
    }
}
