<?php

namespace App\Modules\TenantModules\v1\StockItem\Contracts;

use App\Modules\TenantModules\v1\StockItem\Models\StockItem;
use Illuminate\Database\Eloquent\Collection;

interface StockItemServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?StockItem;

    public function store(array $data): StockItem;

    public function update(array $data, string $id): StockItem;

    public function delete(string $id): bool;

    public function getPurchasableStockItems(): Collection;
}
