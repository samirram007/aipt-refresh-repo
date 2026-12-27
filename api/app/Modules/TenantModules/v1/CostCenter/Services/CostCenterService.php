<?php

namespace App\Modules\TenantModules\v1\CostCenter\Services;

use App\Modules\TenantModules\v1\CostCenter\Contracts\CostCenterServiceInterface;
use App\Modules\TenantModules\v1\CostCenter\Models\CostCenter;
use Illuminate\Database\Eloquent\Collection;

class CostCenterService implements CostCenterServiceInterface
{
    protected $resource = [];

    public function getAll(): Collection
    {
        return CostCenter::with($this->resource)->get();
    }

    public function getById(string $id): ?CostCenter
    {
        return CostCenter::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): CostCenter
    {
        return CostCenter::create($data);
    }

    public function update(array $data, string $id): CostCenter
    {
        $record = CostCenter::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = CostCenter::findOrFail($id);

        return $record->delete();
    }
}
