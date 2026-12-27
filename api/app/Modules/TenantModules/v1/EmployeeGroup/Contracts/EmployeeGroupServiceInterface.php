<?php

namespace App\Modules\TenantModules\v1\EmployeeGroup\Contracts;

use App\Modules\TenantModules\v1\EmployeeGroup\Models\EmployeeGroup;
use Illuminate\Database\Eloquent\Collection;

interface EmployeeGroupServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?EmployeeGroup;

    public function store(array $data): EmployeeGroup;

    public function update(array $data, string $id): EmployeeGroup;

    public function delete(string $id): bool;
}
