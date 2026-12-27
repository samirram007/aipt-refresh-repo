<?php

namespace App\Modules\TenantModules\v1\SalaryStructure\Contracts;

use App\Modules\TenantModules\v1\SalaryStructure\Models\SalaryStructure;
use Illuminate\Database\Eloquent\Collection;

interface SalaryStructureServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?SalaryStructure;

    public function store(array $data): SalaryStructure;

    public function update(array $data, string $id): SalaryStructure;

    public function delete(string $id): bool;
}
