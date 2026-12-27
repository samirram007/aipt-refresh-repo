<?php

namespace App\Modules\TenantModules\v1\CostAllocationRule\Services;

use App\Modules\TenantModules\v1\CostAllocationRule\Contracts\CostAllocationRuleServiceInterface;
use App\Modules\TenantModules\v1\CostAllocationRule\Models\CostAllocationRule;
use Illuminate\Database\Eloquent\Collection;

class CostAllocationRuleService implements CostAllocationRuleServiceInterface
{
    protected $resource = [];

    public function getAll(): Collection
    {
        return CostAllocationRule::with($this->resource)->get();
    }

    public function getById(string $id): ?CostAllocationRule
    {
        return CostAllocationRule::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): CostAllocationRule
    {
        return CostAllocationRule::create($data);
    }

    public function update(array $data, string $id): CostAllocationRule
    {
        $record = CostAllocationRule::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = CostAllocationRule::findOrFail($id);

        return $record->delete();
    }
}
