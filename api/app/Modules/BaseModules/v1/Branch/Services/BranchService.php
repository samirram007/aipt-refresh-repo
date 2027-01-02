<?php

namespace App\Modules\BaseModules\v1\Branch\Services;

use App\Modules\BaseModules\v1\Branch\Contracts\BranchServiceInterface;
use App\Modules\BaseModules\v1\Branch\Models\Branch;
use App\Modules\BaseModules\v1\Branch\Repositories\BranchRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class BranchService extends BaseService implements BranchServiceInterface
{
    public function __construct(BranchRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?Branch
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Branch
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Branch
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
