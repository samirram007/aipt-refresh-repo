<?php

namespace App\Modules\BaseModules\v1\Supplier\Services;

use App\Modules\BaseModules\v1\Supplier\Contracts\SupplierServiceInterface;
use App\Modules\BaseModules\v1\Supplier\Models\Supplier;
use App\Modules\BaseModules\v1\Supplier\Repositories\SupplierRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class SupplierService extends BaseService implements SupplierServiceInterface
{
    public function __construct(SupplierRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?Supplier
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Supplier
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Supplier
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
