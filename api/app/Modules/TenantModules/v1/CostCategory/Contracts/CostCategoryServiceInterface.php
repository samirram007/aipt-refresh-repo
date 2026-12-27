<?php

namespace App\Modules\TenantModules\v1\CostCategory\Contracts;

use App\Modules\TenantModules\v1\CostCategory\Models\CostCategory;
use Illuminate\Database\Eloquent\Collection;

interface CostCategoryServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?CostCategory;

    public function store(array $data): CostCategory;

    public function update(array $data, string $id): CostCategory;

    public function delete(string $id): bool;
}
