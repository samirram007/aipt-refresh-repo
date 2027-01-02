<?php

namespace App\Modules\BaseModules\v1\LeaveType\Services;

use App\Modules\BaseModules\v1\LeaveType\Contracts\LeaveTypeServiceInterface;
use App\Modules\BaseModules\v1\LeaveType\Models\LeaveType;
use App\Modules\BaseModules\v1\LeaveType\Repositories\LeaveTypeRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class LeaveTypeService extends BaseService implements LeaveTypeServiceInterface
{
    public function __construct(LeaveTypeRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?LeaveType
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): LeaveType
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): LeaveType
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
