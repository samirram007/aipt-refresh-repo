<?php

namespace App\Modules\TenantTransactional\v1\Journal\Contracts;

use App\Modules\TenantTransactional\v1\Journal\Models\Journal;
use Illuminate\Database\Eloquent\Collection;

interface JournalServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): Journal;

    public function store(array $data): Journal;

    public function update(array $data, string $id): Journal;

    public function delete(string $id): bool;
}
