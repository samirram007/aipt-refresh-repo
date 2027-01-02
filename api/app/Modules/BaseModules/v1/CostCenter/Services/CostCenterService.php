<?php

namespace App\Modules\BaseModules\v1\CostCenter\Services;

use App\Modules\BaseModules\v1\CostCenter\Contracts\CostCenterServiceInterface;
use App\Modules\BaseModules\v1\CostCenter\Models\CostCenter;
use App\Modules\BaseModules\v1\CostCenter\Repositories\CostCenterRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class CostCenterService extends BaseService implements CostCenterServiceInterface
{
    public function __construct(CostCenterRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?CostCenter
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): CostCenter
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): CostCenter
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
