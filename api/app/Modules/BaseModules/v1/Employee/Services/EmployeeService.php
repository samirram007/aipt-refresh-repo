<?php

namespace App\Modules\BaseModules\v1\Employee\Services;

use App\Modules\BaseModules\v1\Employee\Contracts\EmployeeServiceInterface;
use App\Modules\BaseModules\v1\Employee\Models\Employee;
use App\Modules\BaseModules\v1\Employee\Repositories\EmployeeRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class EmployeeService extends BaseService implements EmployeeServiceInterface
{
    public function __construct(EmployeeRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?Employee
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Employee
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Employee
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
