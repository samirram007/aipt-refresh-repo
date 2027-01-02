<?php

namespace App\Modules\BaseModules\v1\DeliveryPlace\Services;

use App\Modules\BaseModules\v1\DeliveryPlace\Contracts\DeliveryPlaceServiceInterface;
use App\Modules\BaseModules\v1\DeliveryPlace\Models\DeliveryPlace;
use App\Modules\BaseModules\v1\DeliveryPlace\Repositories\DeliveryPlaceRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class DeliveryPlaceService extends BaseService implements DeliveryPlaceServiceInterface
{
    public function __construct(DeliveryPlaceRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?DeliveryPlace
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): DeliveryPlace
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): DeliveryPlace
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
