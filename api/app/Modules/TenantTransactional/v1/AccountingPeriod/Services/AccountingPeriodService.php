<?php

namespace App\Modules\TenantTransactional\v1\AccountingPeriod\Services;

use App\Modules\TenantTransactional\v1\AccountingPeriod\Contracts\AccountingPeriodServiceInterface;
use App\Modules\TenantTransactional\v1\AccountingPeriod\Models\AccountingPeriod;
use Illuminate\Database\Eloquent\Collection;

class AccountingPeriodService implements AccountingPeriodServiceInterface
{
    protected $resource = [];

    public function getAll(): Collection
    {
        return AccountingPeriod::with($this->resource)->get();
    }

    public function getById(string $id): ?AccountingPeriod
    {
        return AccountingPeriod::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): AccountingPeriod
    {
        return AccountingPeriod::create($data);
    }

    public function update(array $data, string $id): AccountingPeriod
    {
        $record = AccountingPeriod::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = AccountingPeriod::findOrFail($id);

        return $record->delete();
    }
}
