<?php

namespace App\Modules\BaseModules\v1\AppMaintenance\Services;

use App\Modules\BaseModules\v1\AppMaintenance\Contracts\AppMaintenanceServiceInterface;
use App\Modules\BaseModules\v1\AppMaintenance\Models\AppMaintenance;
use App\Modules\BaseModules\v1\AppMaintenance\Repositories\AppMaintenanceRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class AppMaintenanceService extends BaseService implements AppMaintenanceServiceInterface
{
    public function __construct(AppMaintenanceRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?AppMaintenance
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): AppMaintenance
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): AppMaintenance
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
