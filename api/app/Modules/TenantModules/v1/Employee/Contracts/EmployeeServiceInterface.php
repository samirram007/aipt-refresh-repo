<?php

namespace App\Modules\TenantModules\v1\Employee\Contracts;

use App\Modules\TenantModules\v1\Employee\Models\Employee;
use Illuminate\Database\Eloquent\Collection;

interface EmployeeServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?Employee;

    public function store(array $data): Employee;

    public function update(array $data, string $id): Employee;

    public function delete(string $id): bool;
}
