<?php

namespace App\Modules\TenantModules\v1\Agent\Contracts;

use App\Modules\TenantModules\v1\Agent\Models\Agent;
use Illuminate\Database\Eloquent\Collection;

interface AgentServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?Agent;

    public function store(array $data): Agent;

    public function update(array $data, string $id): Agent;

    public function delete(string $id): bool;
}
