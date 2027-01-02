<?php

namespace App\Modules\BaseModules\v1\Distributor\Services;

use App\Modules\BaseModules\v1\Distributor\Contracts\DistributorServiceInterface;
use App\Modules\BaseModules\v1\Distributor\Models\Distributor;
use App\Modules\BaseModules\v1\Distributor\Repositories\DistributorRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class DistributorService extends BaseService implements DistributorServiceInterface
{
    public function __construct(DistributorRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?Distributor
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Distributor
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Distributor
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
