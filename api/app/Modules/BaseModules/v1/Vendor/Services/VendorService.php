<?php

namespace App\Modules\BaseModules\v1\Vendor\Services;

use App\Modules\BaseModules\v1\Vendor\Contracts\VendorServiceInterface;
use App\Modules\BaseModules\v1\Vendor\Models\Vendor;
use App\Modules\BaseModules\v1\Vendor\Repositories\VendorRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class VendorService extends BaseService implements VendorServiceInterface
{
    public function __construct(VendorRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?Vendor
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Vendor
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Vendor
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
