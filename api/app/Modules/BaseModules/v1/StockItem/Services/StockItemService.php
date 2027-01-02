<?php

namespace App\Modules\BaseModules\v1\StockItem\Services;

use App\Modules\BaseModules\v1\StockItem\Contracts\StockItemServiceInterface;
use App\Modules\BaseModules\v1\StockItem\Models\StockItem;
use App\Modules\BaseModules\v1\StockItem\Repositories\StockItemRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class StockItemService extends BaseService implements StockItemServiceInterface
{
    public function __construct(StockItemRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?StockItem
    {
        /** @var StockItem $record */
        $record = $this->repository->findOrFail($id);

        return $record;
    }

    public function store(array $data): StockItem
    {
        /** @var StockItem $record */
        $record = $this->repository->create($data);

        return $record->load($this->repository->getWith());
    }

    public function update(array $data, string $id): StockItem
    {
        /** @var StockItem $record */
        $record = $this->repository->update($id, $data);

        return $record->load($this->repository->getWith());
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getPurchasableStockItems(): Collection
    {
        return $this->repository->all();
    }
}
