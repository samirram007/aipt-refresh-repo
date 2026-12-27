<?php

namespace App\Modules\TenantTransactional\v1\StockJournalStorageUnitEntry\Contracts;

use App\Modules\TenantTransactional\v1\StockJournalStorageUnitEntry\Models\StockJournalStorageUnitEntry;
use Illuminate\Database\Eloquent\Collection;

interface StockJournalStorageUnitEntryServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?StockJournalStorageUnitEntry;

    public function store(array $data): StockJournalStorageUnitEntry;

    public function update(array $data, string $id): StockJournalStorageUnitEntry;

    public function delete(string $id): bool;
}
