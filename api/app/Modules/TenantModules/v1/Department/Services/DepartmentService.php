<?php

namespace App\Modules\TenantModules\v1\Department\Services;

use App\Modules\TenantModules\v1\Department\Contracts\DepartmentServiceInterface;
use App\Modules\TenantModules\v1\Department\Models\Department;
use Illuminate\Database\Eloquent\Collection;

class DepartmentService implements DepartmentServiceInterface
{
    protected $resource = [];

    public function getAll(): Collection
    {
        return Department::with($this->resource)->get();
    }

    public function getById(string $id): ?Department
    {
        return Department::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): Department
    {
        return Department::create($data);
    }

    public function update(array $data, string $id): Department
    {
        $record = Department::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = Department::findOrFail($id);

        return $record->delete();
    }
}
