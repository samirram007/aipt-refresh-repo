<?php

namespace App\Modules\BaseModules\v1\DeliveryRoute\Services;

use App\Modules\BaseModules\v1\DeliveryRoute\Contracts\DeliveryRouteServiceInterface;
use App\Modules\BaseModules\v1\DeliveryRoute\Models\DeliveryRoute;
use App\Modules\BaseModules\v1\DeliveryRoute\Repositories\DeliveryRouteRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class DeliveryRouteService extends BaseService implements DeliveryRouteServiceInterface
{
    public function __construct(DeliveryRouteRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?DeliveryRoute
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): DeliveryRoute
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): DeliveryRoute
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
