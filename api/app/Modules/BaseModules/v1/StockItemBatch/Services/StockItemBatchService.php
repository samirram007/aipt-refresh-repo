<?php

namespace App\Modules\BaseModules\v1\StockItemBatch\Services;

use App\Modules\BaseModules\v1\StockItemBatch\Contracts\StockItemBatchServiceInterface;
use App\Modules\BaseModules\v1\StockItemBatch\Models\StockItemBatch;
use App\Modules\BaseModules\v1\StockItemBatch\Repositories\StockItemBatchRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class StockItemBatchService extends BaseService implements StockItemBatchServiceInterface
{
    public function __construct(StockItemBatchRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?StockItemBatch
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): StockItemBatch
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): StockItemBatch
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
