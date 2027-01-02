<?php

namespace App\Modules\BaseModules\v1\StockItemStorageUnit\Services;

use App\Modules\BaseModules\v1\StockItemStorageUnit\Contracts\StockItemStorageUnitServiceInterface;
use App\Modules\BaseModules\v1\StockItemStorageUnit\Models\StockItemStorageUnit;
use App\Modules\BaseModules\v1\StockItemStorageUnit\Repositories\StockItemStorageUnitRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class StockItemStorageUnitService extends BaseService implements StockItemStorageUnitServiceInterface
{
    public function __construct(StockItemStorageUnitRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?StockItemStorageUnit
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): StockItemStorageUnit
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): StockItemStorageUnit
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
