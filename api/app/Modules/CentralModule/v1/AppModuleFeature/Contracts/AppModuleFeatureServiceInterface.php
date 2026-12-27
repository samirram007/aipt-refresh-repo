<?php

namespace App\Modules\CentralModule\v1\AppModuleFeature\Contracts;

use App\Modules\CentralModule\v1\AppModuleFeature\Models\AppModuleFeature;
use Illuminate\Database\Eloquent\Collection;

interface AppModuleFeatureServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?AppModuleFeature;

    public function store(array $data): AppModuleFeature;

    public function update(array $data, string $id): AppModuleFeature;

    public function delete(string $id): bool;

    public function getByRoleAndModule(int $role_id, int $module_id): Collection;
}
