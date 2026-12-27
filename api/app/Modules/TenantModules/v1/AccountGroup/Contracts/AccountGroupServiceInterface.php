<?php

namespace App\Modules\TenantModules\v1\AccountGroup\Contracts;

use App\Modules\TenantModules\v1\AccountGroup\Models\AccountGroup;
use Illuminate\Database\Eloquent\Collection;

interface AccountGroupServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?AccountGroup;

    public function store(array $data): AccountGroup;

    public function update(array $data, string $id): AccountGroup;

    public function delete(string $id): bool;

    public function getCurrentLiabilityGroups(): Collection;
}
