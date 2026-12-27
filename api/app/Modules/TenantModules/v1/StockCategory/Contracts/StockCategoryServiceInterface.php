<?php

namespace App\Modules\TenantModules\v1\StockCategory\Contracts;

use App\Modules\TenantModules\v1\StockCategory\Models\StockCategory;
use Illuminate\Database\Eloquent\Collection;

interface StockCategoryServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?StockCategory;

    public function store(array $data): StockCategory;

    public function update(array $data, string $id): StockCategory;

    public function delete(string $id): bool;
}
