<?php

namespace App\Modules\TenantModules\v1\EmployeeGroup\Services;

use App\Modules\TenantModules\v1\EmployeeGroup\Contracts\EmployeeGroupServiceInterface;
use App\Modules\TenantModules\v1\EmployeeGroup\Models\EmployeeGroup;
use Illuminate\Database\Eloquent\Collection;

class EmployeeGroupService implements EmployeeGroupServiceInterface
{
    protected $resource = ['employees'];

    public function getAll(): Collection
    {
        return EmployeeGroup::with($this->resource)->get();
    }

    public function getById(string $id): ?EmployeeGroup
    {
        return EmployeeGroup::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): EmployeeGroup
    {
        return EmployeeGroup::create($data);
    }

    public function update(array $data, string $id): EmployeeGroup
    {
        $record = EmployeeGroup::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = EmployeeGroup::findOrFail($id);

        return $record->delete();
    }
}
