<?php

namespace App\Modules\TenantModules\v1\StockItemBrand\Services;

use App\Modules\TenantModules\v1\StockItemBrand\Contracts\StockItemBrandServiceInterface;
use App\Modules\TenantModules\v1\StockItemBrand\Models\StockItemBrand;
use Illuminate\Database\Eloquent\Collection;

class StockItemBrandService implements StockItemBrandServiceInterface
{
    protected $resource = [];

    public function getAll(): Collection
    {
        return StockItemBrand::with($this->resource)->get();
    }

    public function getById(string $id): ?StockItemBrand
    {
        return StockItemBrand::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): StockItemBrand
    {
        return StockItemBrand::create($data);
    }

    public function update(array $data, string $id): StockItemBrand
    {
        $record = StockItemBrand::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = StockItemBrand::findOrFail($id);

        return $record->delete();
    }
}
