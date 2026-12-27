<?php

namespace App\Modules\TenantModules\v1\StockItemBrand\Contracts;

use App\Modules\TenantModules\v1\StockItemBrand\Models\StockItemBrand;
use Illuminate\Database\Eloquent\Collection;

interface StockItemBrandServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?StockItemBrand;

    public function store(array $data): StockItemBrand;

    public function update(array $data, string $id): StockItemBrand;

    public function delete(string $id): bool;
}
