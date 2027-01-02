<?php

namespace App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Services;

use App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Contracts\StockJournalStorageUnitEntryServiceInterface;
use App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Models\StockJournalStorageUnitEntry;
use App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Repositories\StockJournalStorageUnitEntryRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class StockJournalStorageUnitEntryService extends BaseService implements StockJournalStorageUnitEntryServiceInterface
{
    public function __construct(StockJournalStorageUnitEntryRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?StockJournalStorageUnitEntry
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): StockJournalStorageUnitEntry
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): StockJournalStorageUnitEntry
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
