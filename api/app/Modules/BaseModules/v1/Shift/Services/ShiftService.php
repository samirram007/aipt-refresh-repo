<?php

namespace App\Modules\BaseModules\v1\Shift\Services;

use App\Modules\BaseModules\v1\Shift\Contracts\ShiftServiceInterface;
use App\Modules\BaseModules\v1\Shift\Models\Shift;
use App\Modules\BaseModules\v1\Shift\Repositories\ShiftRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class ShiftService extends BaseService implements ShiftServiceInterface
{
    public function __construct(ShiftRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?Shift
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Shift
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Shift
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
