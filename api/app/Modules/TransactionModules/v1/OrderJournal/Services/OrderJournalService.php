<?php

namespace App\Modules\TransactionModules\v1\OrderJournal\Services;

use App\Modules\TransactionModules\v1\OrderJournal\Contracts\OrderJournalServiceInterface;
use App\Modules\TransactionModules\v1\OrderJournal\Models\OrderJournal;
use App\Modules\TransactionModules\v1\OrderJournal\Repositories\OrderJournalRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class OrderJournalService extends BaseService implements OrderJournalServiceInterface
{
    public function __construct(OrderJournalRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?OrderJournal
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): OrderJournal
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): OrderJournal
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
