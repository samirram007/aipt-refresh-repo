<?php

namespace App\Modules\TenantModules\v1\Setting\Contracts;

use App\Modules\TenantModules\v1\Setting\Models\Setting;
use Illuminate\Database\Eloquent\Collection;

interface SettingServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): Setting;

    public function store(array $data): Setting;

    public function update(array $data, string $id): Setting;

    public function delete(string $id): bool;
}
