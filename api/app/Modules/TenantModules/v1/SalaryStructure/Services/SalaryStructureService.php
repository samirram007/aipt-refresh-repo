<?php

namespace App\Modules\TenantModules\v1\SalaryStructure\Services;

use App\Modules\TenantModules\v1\SalaryStructure\Contracts\SalaryStructureServiceInterface;
use App\Modules\TenantModules\v1\SalaryStructure\Models\SalaryStructure;
use Illuminate\Database\Eloquent\Collection;

class SalaryStructureService implements SalaryStructureServiceInterface
{
    protected $resource = [];

    public function getAll(): Collection
    {
        return SalaryStructure::with($this->resource)->get();
    }

    public function getById(string $id): ?SalaryStructure
    {
        return SalaryStructure::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): SalaryStructure
    {
        return SalaryStructure::create($data);
    }

    public function update(array $data, string $id): SalaryStructure
    {
        $record = SalaryStructure::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = SalaryStructure::findOrFail($id);

        return $record->delete();
    }
}
