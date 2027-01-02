<?php

namespace App\Modules\BaseModules\v1\TestItem\Services;

use App\Modules\BaseModules\v1\TestItem\Contracts\TestItemServiceInterface;
use App\Modules\BaseModules\v1\TestItem\Models\TestItem;
use App\Modules\BaseModules\v1\TestItem\Repositories\TestItemRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class TestItemService extends BaseService implements TestItemServiceInterface
{
    public function __construct(TestItemRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?TestItem
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): TestItem
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): TestItem
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
