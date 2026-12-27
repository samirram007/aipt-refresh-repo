<?php

namespace App\Modules\TenantModules\v1\UserFiscalYear\Contracts;

use App\Modules\TenantModules\v1\UserFiscalYear\Models\UserFiscalYear;
use Illuminate\Database\Eloquent\Collection;

interface UserFiscalYearServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?UserFiscalYear;

    public function getByUserId(int $userId): ?UserFiscalYear;

    public function store(array $data): UserFiscalYear;

    public function saveReportingPeriod(array $data): UserFiscalYear;

    public function update(array $data, string $id): UserFiscalYear;

    public function delete(string $id): bool;
}
