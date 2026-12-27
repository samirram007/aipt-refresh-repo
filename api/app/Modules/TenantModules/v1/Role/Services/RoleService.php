<?php

namespace App\Modules\TenantModules\v1\Role\Services;

use App\Modules\TenantModules\v1\Role\Contracts\RoleServiceInterface;
use App\Modules\TenantModules\v1\Role\Models\Role;
use Illuminate\Database\Eloquent\Collection;

class RoleService implements RoleServiceInterface
{
    protected $resource = ['permissions.feature.module'];

    public function getAll(): Collection
    {
        // dd(Role::with($this->resource)->get()->toArray());
        return Role::with($this->resource)->get();
    }

    public function getById(string $id): ?Role
    {
        return Role::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): Role
    {
        return Role::create($data);
    }

    public function update(array $data, string $id): Role
    {
        $record = Role::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = Role::findOrFail($id);

        return $record->delete();
    }
}
