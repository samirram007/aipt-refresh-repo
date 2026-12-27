<?php

namespace App\Modules\TenantModules\v1\StockItemStorageUnit\Contracts;

use App\Modules\TenantModules\v1\StockItemStorageUnit\Models\StockItemStorageUnit;
use Illuminate\Database\Eloquent\Collection;

interface StockItemStorageUnitServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?StockItemStorageUnit;

    public function store(array $data): StockItemStorageUnit;

    public function update(array $data, string $id): StockItemStorageUnit;

    public function delete(string $id): bool;
}
