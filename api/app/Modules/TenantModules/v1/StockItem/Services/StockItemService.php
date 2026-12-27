<?php

namespace App\Modules\TenantModules\v1\StockItem\Services;

use App\Modules\TenantModules\v1\StockItem\Contracts\StockItemServiceInterface;
use App\Modules\TenantModules\v1\StockItem\Models\StockItem;
use Illuminate\Database\Eloquent\Collection;

class StockItemService implements StockItemServiceInterface
{
    protected $resource = ['storage_unit', 'alternate_storage_unit'];

    public function getAll(): Collection
    {
        $data = StockItem::with($this->resource)->get();
        // dd($data);

        return $data;
    }

    public function getById(string $id): ?StockItem
    {

        return StockItem::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): StockItem
    {
        // dd($data);
        return StockItem::create($data);
    }

    public function update(array $data, string $id): StockItem
    {
        $record = StockItem::findOrFail($id);
        $record->update($data);
        $record->refresh();

        return $record;
    }

    public function delete(string $id): bool
    {
        $record = StockItem::findOrFail($id);

        return $record->delete();
    }

    public function getPurchasableStockItems(): Collection
    {
        return StockItem::with($this->resource)->get();
    }
}
