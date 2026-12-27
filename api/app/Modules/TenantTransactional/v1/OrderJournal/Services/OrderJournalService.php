<?php

namespace App\Modules\TenantTransactional\v1\OrderJournal\Services;

use App\Modules\TenantTransactional\v1\OrderJournal\Contracts\OrderJournalServiceInterface;
use App\Modules\TenantTransactional\v1\OrderJournal\Models\OrderJournal;
use Illuminate\Database\Eloquent\Collection;

class OrderJournalService implements OrderJournalServiceInterface
{
    protected $resource = [];

    public function getAll(): Collection
    {
        return OrderJournal::with($this->resource)->get();
    }

    public function getById(string $id): ?OrderJournal
    {
        return OrderJournal::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): OrderJournal
    {
        return OrderJournal::create($data);
    }

    public function update(array $data, string $id): OrderJournal
    {
        $record = OrderJournal::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = OrderJournal::findOrFail($id);

        return $record->delete();
    }
}
