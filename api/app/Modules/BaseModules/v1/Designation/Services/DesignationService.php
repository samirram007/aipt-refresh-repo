<?php

namespace App\Modules\BaseModules\v1\Designation\Services;

use App\Modules\BaseModules\v1\Designation\Contracts\DesignationServiceInterface;
use App\Modules\BaseModules\v1\Designation\Models\Designation;
use App\Modules\BaseModules\v1\Designation\Repositories\DesignationRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class DesignationService extends BaseService implements DesignationServiceInterface
{
    public function __construct(DesignationRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?Designation
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Designation
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Designation
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
