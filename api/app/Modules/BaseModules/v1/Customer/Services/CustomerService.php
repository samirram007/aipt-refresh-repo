<?php

namespace App\Modules\BaseModules\v1\Customer\Services;

use App\Modules\BaseModules\v1\Customer\Contracts\CustomerServiceInterface;
use App\Modules\BaseModules\v1\Customer\Models\Customer;
use App\Modules\BaseModules\v1\Customer\Repositories\CustomerRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class CustomerService extends BaseService implements CustomerServiceInterface
{
    public function __construct(CustomerRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?Customer
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Customer
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Customer
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
