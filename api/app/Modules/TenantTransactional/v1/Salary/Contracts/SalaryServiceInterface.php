<?php

namespace App\Modules\TenantTransactional\v1\Salary\Contracts;

use App\Modules\TenantTransactional\v1\Salary\Models\Salary;
use Illuminate\Database\Eloquent\Collection;

interface SalaryServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?Salary;

    public function store(array $data): Salary;

    public function update(array $data, string $id): Salary;

    public function delete(string $id): bool;
}
