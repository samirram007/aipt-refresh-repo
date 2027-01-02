<?php

namespace App\Modules\BaseModules\v1\DeliveryVehicle\Services;

use App\Modules\BaseModules\v1\DeliveryVehicle\Contracts\DeliveryVehicleServiceInterface;
use App\Modules\BaseModules\v1\DeliveryVehicle\Models\DeliveryVehicle;
use App\Modules\BaseModules\v1\DeliveryVehicle\Repositories\DeliveryVehicleRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class DeliveryVehicleService extends BaseService implements DeliveryVehicleServiceInterface
{
    public function __construct(DeliveryVehicleRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?DeliveryVehicle
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): DeliveryVehicle
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): DeliveryVehicle
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
