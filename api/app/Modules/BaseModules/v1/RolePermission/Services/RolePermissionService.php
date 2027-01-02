<?php

namespace App\Modules\BaseModules\v1\RolePermission\Services;

use App\Modules\BaseModules\v1\RolePermission\Contracts\RolePermissionServiceInterface;
use App\Modules\BaseModules\v1\RolePermission\Models\RolePermission;
use App\Modules\BaseModules\v1\RolePermission\Repositories\RolePermissionRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class RolePermissionService extends BaseService implements RolePermissionServiceInterface
{
    public function __construct(RolePermissionRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?RolePermission
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): RolePermission
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): RolePermission
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
