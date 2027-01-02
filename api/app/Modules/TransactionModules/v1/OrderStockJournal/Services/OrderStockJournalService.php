<?php

namespace App\Modules\TransactionModules\v1\OrderStockJournal\Services;

use App\Modules\TransactionModules\v1\OrderStockJournal\Contracts\OrderStockJournalServiceInterface;
use App\Modules\TransactionModules\v1\OrderStockJournal\Models\OrderStockJournal;
use App\Modules\TransactionModules\v1\OrderStockJournal\Repositories\OrderStockJournalRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class OrderStockJournalService extends BaseService implements OrderStockJournalServiceInterface
{
    public function __construct(OrderStockJournalRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?OrderStockJournal
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): OrderStockJournal
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): OrderStockJournal
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
