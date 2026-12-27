<?php

namespace App\Modules\TenantModules\v1\UserRole\Contracts;

use App\Modules\TenantModules\v1\UserRole\Models\UserRole;
use Illuminate\Database\Eloquent\Collection;

interface UserRoleServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?UserRole;

    public function store(array $data): UserRole|bool|null;

    public function update(array $data, string $id): UserRole;

    public function delete(string $id): bool;
}
