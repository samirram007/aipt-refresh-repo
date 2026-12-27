<?php

namespace App\Modules\TenantModules\v1\Agent\Services;

use App\Modules\TenantModules\v1\Agent\Contracts\AgentServiceInterface;
use App\Modules\TenantModules\v1\Agent\Models\Agent;
use Illuminate\Database\Eloquent\Collection;

class AgentService implements AgentServiceInterface
{
    protected $resource = [];

    public function getAll(): Collection
    {
        return Agent::with($this->resource)->get();
    }

    public function getById(string $id): ?Agent
    {
        return Agent::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): Agent
    {
        return Agent::create($data);
    }

    public function update(array $data, string $id): Agent
    {
        $record = Agent::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = Agent::findOrFail($id);

        return $record->delete();
    }
}
