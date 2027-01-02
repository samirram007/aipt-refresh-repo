<?php

namespace App\Modules\BaseModules\v1\Agent\Services;

use App\Modules\BaseModules\v1\Agent\Contracts\AgentServiceInterface;
use App\Modules\BaseModules\v1\Agent\Models\Agent;
use App\Modules\BaseModules\v1\Agent\Repositories\AgentRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class AgentService extends BaseService implements AgentServiceInterface
{
    public function __construct(AgentRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?Agent
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Agent
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Agent
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
