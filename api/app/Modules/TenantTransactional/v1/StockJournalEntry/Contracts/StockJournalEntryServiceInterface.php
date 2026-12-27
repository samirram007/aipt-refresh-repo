<?php

namespace App\Modules\TenantTransactional\v1\StockJournalEntry\Contracts;

use App\Modules\TenantTransactional\v1\StockJournalEntry\Models\StockJournalEntry;
use Illuminate\Database\Eloquent\Collection;

interface StockJournalEntryServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?StockJournalEntry;

    public function store(array $data): StockJournalEntry;

    public function update(array $data, string $id): StockJournalEntry;

    public function delete(string $id): bool;

    public function getByStockJournalId(int $stockJournalId): Collection;
}
