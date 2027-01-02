<?php

namespace App\Modules\BaseModules\v1\StorageUnit\Services;

use App\Modules\BaseModules\v1\StorageUnit\Contracts\StorageUnitServiceInterface;
use App\Modules\BaseModules\v1\StorageUnit\Models\StorageUnit;
use App\Modules\BaseModules\v1\StorageUnit\Repositories\StorageUnitRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class StorageUnitService extends BaseService implements StorageUnitServiceInterface
{
    public function __construct(StorageUnitRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?StorageUnit
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): StorageUnit
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): StorageUnit
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
