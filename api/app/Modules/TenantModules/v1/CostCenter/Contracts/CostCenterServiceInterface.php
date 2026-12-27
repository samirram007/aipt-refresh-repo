<?php

namespace App\Modules\TenantModules\v1\CostCenter\Contracts;

use App\Modules\TenantModules\v1\CostCenter\Models\CostCenter;
use Illuminate\Database\Eloquent\Collection;

interface CostCenterServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?CostCenter;

    public function store(array $data): CostCenter;

    public function update(array $data, string $id): CostCenter;

    public function delete(string $id): bool;
}
