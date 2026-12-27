<?php

namespace App\Modules\TenantModules\v1\RolePermission\Contracts;

use App\Modules\TenantModules\v1\RolePermission\Models\RolePermission;
use Illuminate\Database\Eloquent\Collection;

interface RolePermissionServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?RolePermission;

    public function store(array $data): RolePermission;

    public function update(array $data, string $id): RolePermission;

    public function delete(string $id): bool;
}
