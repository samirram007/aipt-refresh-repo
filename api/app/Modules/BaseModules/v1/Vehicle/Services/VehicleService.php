<?php

namespace App\Modules\BaseModules\v1\Vehicle\Services;

use App\Modules\BaseModules\v1\Vehicle\Contracts\VehicleServiceInterface;
use App\Modules\BaseModules\v1\Vehicle\Models\Vehicle;
use App\Modules\BaseModules\v1\Vehicle\Repositories\VehicleRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class VehicleService extends BaseService implements VehicleServiceInterface
{
    public function __construct(VehicleRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?Vehicle
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Vehicle
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Vehicle
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
