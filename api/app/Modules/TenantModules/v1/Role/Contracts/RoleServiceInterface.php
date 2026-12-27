<?php

namespace App\Modules\TenantModules\v1\Role\Contracts;

use App\Modules\TenantModules\v1\Role\Models\Role;
use Illuminate\Database\Eloquent\Collection;

interface RoleServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?Role;

    public function store(array $data): Role;

    public function update(array $data, string $id): Role;

    public function delete(string $id): bool;
}
