<?php

namespace App\Modules\BaseModules\v1\CostCategory\Services;

use App\Modules\BaseModules\v1\CostCategory\Contracts\CostCategoryServiceInterface;
use App\Modules\BaseModules\v1\CostCategory\Models\CostCategory;
use App\Modules\BaseModules\v1\CostCategory\Repositories\CostCategoryRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class CostCategoryService extends BaseService implements CostCategoryServiceInterface
{
    public function __construct(CostCategoryRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?CostCategory
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): CostCategory
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): CostCategory
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
