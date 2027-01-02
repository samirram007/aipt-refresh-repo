<?php

namespace App\Modules\BaseModules\v1\StockCategory\Services;

use App\Modules\BaseModules\v1\StockCategory\Contracts\StockCategoryServiceInterface;
use App\Modules\BaseModules\v1\StockCategory\Models\StockCategory;
use App\Modules\BaseModules\v1\StockCategory\Repositories\StockCategoryRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class StockCategoryService extends BaseService implements StockCategoryServiceInterface
{
    public function __construct(StockCategoryRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?StockCategory
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): StockCategory
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): StockCategory
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
