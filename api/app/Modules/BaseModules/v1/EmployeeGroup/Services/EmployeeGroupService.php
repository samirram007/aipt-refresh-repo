<?php

namespace App\Modules\BaseModules\v1\EmployeeGroup\Services;

use App\Modules\BaseModules\v1\EmployeeGroup\Contracts\EmployeeGroupServiceInterface;
use App\Modules\BaseModules\v1\EmployeeGroup\Models\EmployeeGroup;
use App\Modules\BaseModules\v1\EmployeeGroup\Repositories\EmployeeGroupRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class EmployeeGroupService extends BaseService implements EmployeeGroupServiceInterface
{
    public function __construct(EmployeeGroupRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?EmployeeGroup
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): EmployeeGroup
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): EmployeeGroup
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
