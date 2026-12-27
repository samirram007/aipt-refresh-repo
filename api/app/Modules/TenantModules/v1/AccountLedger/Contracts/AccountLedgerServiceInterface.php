<?php

namespace App\Modules\TenantModules\v1\AccountLedger\Contracts;

use App\Modules\TenantModules\v1\AccountLedger\Models\AccountLedger;
use Illuminate\Database\Eloquent\Collection;

interface AccountLedgerServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): AccountLedger;

    public function store(array $data): AccountLedger;

    public function update(array $data, string $id): AccountLedger;

    public function delete(string $id): bool;

    public function getLedgerBalance(string $id): ?array;

    public function getPurchaseLedgers(): Collection;

    public function getSaleLedgers(): Collection;

    public function getSupplierLedgers(): Collection;

    public function getDistributorLedgers(): Collection;

    public function getStockInHandLedgers(): Collection;
}
