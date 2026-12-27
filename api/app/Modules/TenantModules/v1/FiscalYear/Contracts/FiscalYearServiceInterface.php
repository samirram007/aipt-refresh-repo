<?php

namespace App\Modules\TenantModules\v1\FiscalYear\Contracts;

use App\Modules\TenantModules\v1\FiscalYear\Models\FiscalYear;
use Illuminate\Database\Eloquent\Collection;

interface FiscalYearServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?FiscalYear;

    public function store(array $data): FiscalYear;

    public function update(array $data, string $id): FiscalYear;

    public function delete(string $id): bool;
}
