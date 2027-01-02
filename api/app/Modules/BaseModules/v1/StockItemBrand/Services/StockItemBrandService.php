<?php

namespace App\Modules\BaseModules\v1\StockItemBrand\Services;

use App\Modules\BaseModules\v1\StockItemBrand\Contracts\StockItemBrandServiceInterface;
use App\Modules\BaseModules\v1\StockItemBrand\Models\StockItemBrand;
use App\Modules\BaseModules\v1\StockItemBrand\Repositories\StockItemBrandRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class StockItemBrandService extends BaseService implements StockItemBrandServiceInterface
{
    public function __construct(StockItemBrandRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?StockItemBrand
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): StockItemBrand
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): StockItemBrand
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
