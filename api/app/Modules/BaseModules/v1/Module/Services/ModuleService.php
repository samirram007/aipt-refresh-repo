<?php

namespace App\Modules\BaseModules\v1\Module\Services;

use App\Modules\BaseModules\v1\Module\Contracts\ModuleServiceInterface;
use App\Modules\BaseModules\v1\Module\Models\Module;
use App\Modules\BaseModules\v1\Module\Repositories\ModuleRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class ModuleService extends BaseService implements ModuleServiceInterface
{
    public function __construct(ModuleRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): Module
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Module
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Module
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
