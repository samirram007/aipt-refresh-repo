<?php

namespace App\Modules\BaseModules\v1\Holiday\Services;

use App\Modules\BaseModules\v1\Holiday\Contracts\HolidayServiceInterface;
use App\Modules\BaseModules\v1\Holiday\Models\Holiday;
use App\Modules\BaseModules\v1\Holiday\Repositories\HolidayRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class HolidayService extends BaseService implements HolidayServiceInterface
{
    public function __construct(HolidayRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?Holiday
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Holiday
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Holiday
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
