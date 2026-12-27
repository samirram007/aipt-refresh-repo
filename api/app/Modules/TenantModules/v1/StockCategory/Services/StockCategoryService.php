<?php

namespace App\Modules\TenantModules\v1\StockCategory\Services;

use App\Modules\TenantModules\v1\StockCategory\Contracts\StockCategoryServiceInterface;
use App\Modules\TenantModules\v1\StockCategory\Models\StockCategory;
use Illuminate\Database\Eloquent\Collection;

class StockCategoryService implements StockCategoryServiceInterface
{
    protected $resource = ['parent'];

    public function getAll(): Collection
    {
        return StockCategory::with($this->resource)->get();
    }

    public function getById(string $id): ?StockCategory
    {
        return StockCategory::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): StockCategory
    {
        return StockCategory::create($data);
    }

    public function update(array $data, string $id): StockCategory
    {
        $record = StockCategory::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = StockCategory::findOrFail($id);

        return $record->delete();
    }
}
