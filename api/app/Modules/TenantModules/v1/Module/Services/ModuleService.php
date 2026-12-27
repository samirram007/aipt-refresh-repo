<?php

namespace App\Modules\TenantModules\v1\Module\Services;

use App\Modules\TenantModules\v1\Module\Contracts\ModuleServiceInterface;
use App\Modules\TenantModules\v1\Module\Models\Module;
use Illuminate\Database\Eloquent\Collection;

class ModuleService implements ModuleServiceInterface
{
    public function getAll(): Collection
    {
        return Module::all();
    }

    public function getById(string $id): Module
    {
        return Module::findOrFail($id);
    }

    public function store(array $data): Module
    {
        return Module::create($data);
    }

    public function update(array $data, string $id): Module
    {
        $record = Module::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = Module::findOrFail($id);

        return $record->delete();
    }
}
