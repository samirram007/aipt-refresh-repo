<?php

namespace App\Modules\TenantModules\v1\Department\Contracts;

use App\Modules\TenantModules\v1\Department\Models\Department;
use Illuminate\Database\Eloquent\Collection;

interface DepartmentServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?Department;

    public function store(array $data): Department;

    public function update(array $data, string $id): Department;

    public function delete(string $id): bool;
}
