<?php

namespace App\Modules\TenantTransactional\v1\StockJournal\Contracts;

use App\Modules\TenantTransactional\v1\StockJournal\Models\StockJournal;
use Illuminate\Database\Eloquent\Collection;

interface StockJournalServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?StockJournal;

    public function store(array $data): StockJournal;

    public function update(array $data, string $id): StockJournal;

    public function delete(string $id): bool;
}
