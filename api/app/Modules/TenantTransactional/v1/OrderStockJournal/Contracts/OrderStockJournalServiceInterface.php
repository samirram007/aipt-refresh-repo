<?php

namespace App\Modules\TenantTransactional\v1\OrderStockJournal\Contracts;

use App\Modules\TenantTransactional\v1\OrderStockJournal\Models\OrderStockJournal;
use Illuminate\Database\Eloquent\Collection;

interface OrderStockJournalServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?OrderStockJournal;

    public function store(array $data): OrderStockJournal;

    public function update(array $data, string $id): OrderStockJournal;

    public function delete(string $id): bool;
}
