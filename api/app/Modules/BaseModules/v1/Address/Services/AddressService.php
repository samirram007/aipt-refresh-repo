<?php

namespace App\Modules\BaseModules\v1\Address\Services;

use App\Modules\BaseModules\v1\Address\Contracts\AddressServiceInterface;
use App\Modules\BaseModules\v1\Address\Models\Address;
use App\Modules\BaseModules\v1\Address\Repositories\AddressRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class AddressService extends BaseService implements AddressServiceInterface
{
    public function __construct(AddressRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?Address
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Address
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Address
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
