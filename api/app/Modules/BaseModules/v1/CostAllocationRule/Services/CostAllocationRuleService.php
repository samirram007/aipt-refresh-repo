<?php

namespace App\Modules\BaseModules\v1\CostAllocationRule\Services;

use App\Modules\BaseModules\v1\CostAllocationRule\Contracts\CostAllocationRuleServiceInterface;
use App\Modules\BaseModules\v1\CostAllocationRule\Models\CostAllocationRule;
use App\Modules\BaseModules\v1\CostAllocationRule\Repositories\CostAllocationRuleRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class CostAllocationRuleService extends BaseService implements CostAllocationRuleServiceInterface
{
    public function __construct(CostAllocationRuleRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?CostAllocationRule
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): CostAllocationRule
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): CostAllocationRule
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
