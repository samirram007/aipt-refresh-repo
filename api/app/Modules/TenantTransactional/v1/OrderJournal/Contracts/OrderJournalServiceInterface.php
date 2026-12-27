<?php

namespace App\Modules\TenantTransactional\v1\OrderJournal\Contracts;

use App\Modules\TenantTransactional\v1\OrderJournal\Models\OrderJournal;
use Illuminate\Database\Eloquent\Collection;

interface OrderJournalServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?OrderJournal;

    public function store(array $data): OrderJournal;

    public function update(array $data, string $id): OrderJournal;

    public function delete(string $id): bool;
}
