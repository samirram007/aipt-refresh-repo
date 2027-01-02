<?php

namespace App\Modules\BaseModules\v1\StockGroup\Services;

use App\Modules\BaseModules\v1\StockGroup\Contracts\StockGroupServiceInterface;
use App\Modules\BaseModules\v1\StockGroup\Models\StockGroup;
use App\Modules\BaseModules\v1\StockGroup\Repositories\StockGroupRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class StockGroupService extends BaseService implements StockGroupServiceInterface
{
    public function __construct(StockGroupRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?StockGroup
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): StockGroup
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): StockGroup
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
