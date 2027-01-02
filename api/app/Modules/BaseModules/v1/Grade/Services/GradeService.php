<?php

namespace App\Modules\BaseModules\v1\Grade\Services;

use App\Modules\BaseModules\v1\Grade\Contracts\GradeServiceInterface;
use App\Modules\BaseModules\v1\Grade\Models\Grade;
use App\Modules\BaseModules\v1\Grade\Repositories\GradeRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class GradeService extends BaseService implements GradeServiceInterface
{
    public function __construct(GradeRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?Grade
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Grade
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Grade
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
