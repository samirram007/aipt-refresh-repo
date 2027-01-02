<?php

namespace App\Modules\BaseModules\v1\StockItemSerial\Services;

use App\Modules\BaseModules\v1\StockItemSerial\Contracts\StockItemSerialServiceInterface;
use App\Modules\BaseModules\v1\StockItemSerial\Models\StockItemSerial;
use App\Modules\BaseModules\v1\StockItemSerial\Repositories\StockItemSerialRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class StockItemSerialService extends BaseService implements StockItemSerialServiceInterface
{
    public function __construct(StockItemSerialRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?StockItemSerial
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): StockItemSerial
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): StockItemSerial
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
