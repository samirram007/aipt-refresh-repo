<?php

namespace App\Modules\TenantTransactional\v1\AccountingPeriod\Contracts;

use App\Modules\TenantTransactional\v1\AccountingPeriod\Models\AccountingPeriod;
use Illuminate\Database\Eloquent\Collection;

interface AccountingPeriodServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?AccountingPeriod;

    public function store(array $data): AccountingPeriod;

    public function update(array $data, string $id): AccountingPeriod;

    public function delete(string $id): bool;
}
