<?php

namespace App\Modules\TenantModules\v1\Vehicle\Contracts;

use App\Modules\TenantModules\v1\Vehicle\Models\Vehicle;
use Illuminate\Database\Eloquent\Collection;

interface VehicleServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?Vehicle;

    public function store(array $data): Vehicle;

    public function update(array $data, string $id): Vehicle;

    public function delete(string $id): bool;
}
