<?php

namespace App\Modules\TenantModules\v1\Module\Contracts;

use App\Modules\TenantModules\v1\Module\Models\Module;
use Illuminate\Database\Eloquent\Collection;

interface ModuleServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): Module;

    public function store(array $data): Module;

    public function update(array $data, string $id): Module;

    public function delete(string $id): bool;
}
