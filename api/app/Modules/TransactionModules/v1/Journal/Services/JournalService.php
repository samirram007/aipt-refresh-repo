<?php

namespace App\Modules\TransactionModules\v1\Journal\Services;

use App\Modules\TransactionModules\v1\Journal\Contracts\JournalServiceInterface;
use App\Modules\TransactionModules\v1\Journal\Models\Journal;
use App\Modules\TransactionModules\v1\Journal\Repositories\JournalRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class JournalService extends BaseService implements JournalServiceInterface
{
    public function __construct(JournalRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): Journal
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Journal
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Journal
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
