<?php

namespace App\Modules\TenantModules\v1\AppMaintenance\Contracts;

use App\Modules\TenantModules\v1\AppMaintenance\Models\AppMaintenance;
use Illuminate\Database\Eloquent\Collection;

interface AppMaintenanceServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?AppMaintenance;

    public function store(array $data): AppMaintenance;

    public function update(array $data, string $id): AppMaintenance;

    public function delete(string $id): bool;
}
