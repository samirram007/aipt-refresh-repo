<?php

namespace App\Modules\BaseModules\v1\Department\Services;

use App\Modules\BaseModules\v1\Department\Contracts\DepartmentServiceInterface;
use App\Modules\BaseModules\v1\Department\Models\Department;
use App\Modules\BaseModules\v1\Department\Repositories\DepartmentRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class DepartmentService extends BaseService implements DepartmentServiceInterface
{
    public function __construct(DepartmentRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?Department
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Department
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Department
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
