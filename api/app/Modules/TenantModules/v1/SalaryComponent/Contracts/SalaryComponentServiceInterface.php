<?php

namespace App\Modules\TenantModules\v1\SalaryComponent\Contracts;

use App\Modules\TenantModules\v1\SalaryComponent\Models\SalaryComponent;
use Illuminate\Database\Eloquent\Collection;

interface SalaryComponentServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?SalaryComponent;

    public function store(array $data): SalaryComponent;

    public function update(array $data, string $id): SalaryComponent;

    public function delete(string $id): bool;
}
