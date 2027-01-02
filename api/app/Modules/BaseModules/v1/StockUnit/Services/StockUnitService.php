<?php

namespace App\Modules\BaseModules\v1\StockUnit\Services;

use App\Modules\BaseModules\v1\StockUnit\Contracts\StockUnitServiceInterface;
use App\Modules\BaseModules\v1\StockUnit\Models\StockUnit;
use App\Modules\BaseModules\v1\StockUnit\Repositories\StockUnitRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class StockUnitService extends BaseService implements StockUnitServiceInterface
{
    public function __construct(StockUnitRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?StockUnit
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): StockUnit
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): StockUnit
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
