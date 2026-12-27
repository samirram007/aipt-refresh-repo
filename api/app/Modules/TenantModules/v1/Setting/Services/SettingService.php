<?php

namespace App\Modules\TenantModules\v1\Setting\Services;

use App\Modules\TenantModules\v1\Setting\Contracts\SettingServiceInterface;
use App\Modules\TenantModules\v1\Setting\Models\Setting;
use Illuminate\Database\Eloquent\Collection;

class SettingService implements SettingServiceInterface
{
    public function getAll(): Collection
    {
        return Setting::all();
    }

    public function getById(string $id): Setting
    {
        return Setting::findOrFail($id);
    }

    public function store(array $data): Setting
    {
        return Setting::create($data);
    }

    public function update(array $data, string $id): Setting
    {
        $record = Setting::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = Setting::findOrFail($id);

        return $record->delete();
    }
}
