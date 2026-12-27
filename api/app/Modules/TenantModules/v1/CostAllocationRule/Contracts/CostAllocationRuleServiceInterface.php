<?php

namespace App\Modules\TenantModules\v1\CostAllocationRule\Contracts;

use App\Modules\TenantModules\v1\CostAllocationRule\Models\CostAllocationRule;
use Illuminate\Database\Eloquent\Collection;

interface CostAllocationRuleServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?CostAllocationRule;

    public function store(array $data): CostAllocationRule;

    public function update(array $data, string $id): CostAllocationRule;

    public function delete(string $id): bool;
}
