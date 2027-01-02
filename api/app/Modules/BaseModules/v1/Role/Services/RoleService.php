<?php

namespace App\Modules\BaseModules\v1\Role\Services;

use App\Modules\BaseModules\v1\Role\Contracts\RoleServiceInterface;
use App\Modules\BaseModules\v1\Role\Models\Role;
use App\Modules\BaseModules\v1\Role\Repositories\RoleRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class RoleService extends BaseService implements RoleServiceInterface
{
    public function __construct(RoleRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?Role
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Role
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Role
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
