<?php

namespace App\Modules\BaseModules\v1\SalaryComponent\Services;

use App\Modules\BaseModules\v1\SalaryComponent\Contracts\SalaryComponentServiceInterface;
use App\Modules\BaseModules\v1\SalaryComponent\Models\SalaryComponent;
use App\Modules\BaseModules\v1\SalaryComponent\Repositories\SalaryComponentRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class SalaryComponentService extends BaseService implements SalaryComponentServiceInterface
{
    public function __construct(SalaryComponentRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?SalaryComponent
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): SalaryComponent
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): SalaryComponent
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
