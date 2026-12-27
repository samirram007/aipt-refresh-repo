<?php

namespace App\Modules\TenantTransactional\v1\Journal\Services;

use App\Modules\TenantTransactional\v1\Journal\Contracts\JournalServiceInterface;
use App\Modules\TenantTransactional\v1\Journal\Models\Journal;
use Illuminate\Database\Eloquent\Collection;

class JournalService implements JournalServiceInterface
{
    public function getAll(): Collection
    {
        return Journal::all();
    }

    public function getById(string $id): Journal
    {
        return Journal::findOrFail($id);
    }

    public function store(array $data): Journal
    {
        return Journal::create($data);
    }

    public function update(array $data, string $id): Journal
    {
        $record = Journal::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = Journal::findOrFail($id);

        return $record->delete();
    }
}
