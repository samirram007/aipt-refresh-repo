<?php

namespace App\Modules\TransactionModules\v1\Salary\Services;

use App\Modules\TransactionModules\v1\Salary\Contracts\SalaryServiceInterface;
use App\Modules\TransactionModules\v1\Salary\Models\Salary;
use App\Modules\TransactionModules\v1\Salary\Repositories\SalaryRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class SalaryService extends BaseService implements SalaryServiceInterface
{
    public function __construct(SalaryRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?Salary
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Salary
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Salary
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
