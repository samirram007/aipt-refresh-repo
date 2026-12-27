<?php

namespace App\Modules\TenantModules\v1\StorageUnit\Contracts;

use App\Modules\TenantModules\v1\StorageUnit\Models\StorageUnit;
use Illuminate\Database\Eloquent\Collection;

interface StorageUnitServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?StorageUnit;

    public function store(array $data): StorageUnit;

    public function update(array $data, string $id): StorageUnit;

    public function delete(string $id): bool;
}
