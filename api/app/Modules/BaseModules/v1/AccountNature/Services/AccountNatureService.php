<?php

namespace App\Modules\BaseModules\v1\AccountNature\Services;

use App\Modules\BaseModules\v1\AccountNature\Contracts\AccountNatureServiceInterface;
use App\Modules\BaseModules\v1\AccountNature\Models\AccountNature;
use App\Modules\BaseModules\v1\AccountNature\Repositories\AccountNatureRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class AccountNatureService extends BaseService implements AccountNatureServiceInterface
{
    public function __construct(AccountNatureRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?AccountNature
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): AccountNature
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): AccountNature
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
