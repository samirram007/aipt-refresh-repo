<?php

namespace App\Modules\BaseModules\v1\SalaryStructure\Services;

use App\Modules\BaseModules\v1\SalaryStructure\Contracts\SalaryStructureServiceInterface;
use App\Modules\BaseModules\v1\SalaryStructure\Models\SalaryStructure;
use App\Modules\BaseModules\v1\SalaryStructure\Repositories\SalaryStructureRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class SalaryStructureService extends BaseService implements SalaryStructureServiceInterface
{
    public function __construct(SalaryStructureRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?SalaryStructure
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): SalaryStructure
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): SalaryStructure
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
