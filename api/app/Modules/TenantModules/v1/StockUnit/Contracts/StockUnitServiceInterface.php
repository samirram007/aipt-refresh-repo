<?php

namespace App\Modules\TenantModules\v1\StockUnit\Contracts;

use App\Modules\TenantModules\v1\StockUnit\Models\StockUnit;
use Illuminate\Database\Eloquent\Collection;

interface StockUnitServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?StockUnit;

    public function store(array $data): StockUnit;

    public function update(array $data, string $id): StockUnit;

    public function delete(string $id): bool;
}
