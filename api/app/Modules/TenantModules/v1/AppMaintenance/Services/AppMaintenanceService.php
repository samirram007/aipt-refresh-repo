<?php

namespace App\Modules\TenantModules\v1\AppMaintenance\Services;

use App\Modules\TenantModules\v1\AppMaintenance\Contracts\AppMaintenanceServiceInterface;
use App\Modules\TenantModules\v1\AppMaintenance\Models\AppMaintenance;
use Illuminate\Database\Eloquent\Collection;

class AppMaintenanceService implements AppMaintenanceServiceInterface
{
    public function getAll(): Collection
    {
        return AppMaintenance::all();
    }

    public function getById(string $id): ?AppMaintenance
    {
        return AppMaintenance::findOrFail($id);
    }

    public function store(array $data): AppMaintenance
    {
        return AppMaintenance::create($data);
    }

    public function update(array $data, string $id): AppMaintenance
    {
        $record = AppMaintenance::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = AppMaintenance::findOrFail($id);

        return $record->delete();
    }
}
