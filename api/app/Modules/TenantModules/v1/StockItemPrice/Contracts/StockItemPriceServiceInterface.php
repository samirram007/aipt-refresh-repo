<?php

namespace App\Modules\TenantModules\v1\StockItemPrice\Contracts;

use App\Modules\TenantModules\v1\StockItemPrice\Models\StockItemPrice;
use Illuminate\Database\Eloquent\Collection;

interface StockItemPriceServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?StockItemPrice;

    public function store(array $data): StockItemPrice;

    public function update(array $data, string $id): StockItemPrice;

    public function delete(string $id): bool;
}
