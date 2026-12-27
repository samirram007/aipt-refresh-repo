<?php

namespace App\Modules\TenantTransactional\v1\OrderStockJournal\Services;

use App\Modules\TenantTransactional\v1\OrderStockJournal\Contracts\OrderStockJournalServiceInterface;
use App\Modules\TenantTransactional\v1\OrderStockJournal\Models\OrderStockJournal;
use Illuminate\Database\Eloquent\Collection;

class OrderStockJournalService implements OrderStockJournalServiceInterface
{
    protected $resource = [];

    public function getAll(): Collection
    {
        return OrderStockJournal::with($this->resource)->get();
    }

    public function getById(string $id): ?OrderStockJournal
    {
        return OrderStockJournal::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): OrderStockJournal
    {
        return OrderStockJournal::create($data);
    }

    public function update(array $data, string $id): OrderStockJournal
    {
        $record = OrderStockJournal::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = OrderStockJournal::findOrFail($id);

        return $record->delete();
    }
}
