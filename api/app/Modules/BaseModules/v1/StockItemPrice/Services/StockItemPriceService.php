<?php

namespace App\Modules\BaseModules\v1\StockItemPrice\Services;

use App\Modules\BaseModules\v1\StockItemPrice\Contracts\StockItemPriceServiceInterface;
use App\Modules\BaseModules\v1\StockItemPrice\Models\StockItemPrice;
use App\Modules\BaseModules\v1\StockItemPrice\Repositories\StockItemPriceRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class StockItemPriceService extends BaseService implements StockItemPriceServiceInterface
{
    public function __construct(StockItemPriceRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?StockItemPrice
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): StockItemPrice
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): StockItemPrice
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
