<?php

namespace App\Modules\BaseModules\v1\UserRole\Services;

use App\Modules\BaseModules\v1\UserRole\Contracts\UserRoleServiceInterface;
use App\Modules\BaseModules\v1\UserRole\Models\UserRole;
use App\Modules\BaseModules\v1\UserRole\Repositories\UserRoleRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class UserRoleService extends BaseService implements UserRoleServiceInterface
{
    public function __construct(UserRoleRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?UserRole
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): UserRole|bool|null
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): UserRole
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
