<?php

namespace App\Modules\TenantModules\v1\Distributor\Contracts;

use App\Modules\TenantModules\v1\Distributor\Models\Distributor;
use Illuminate\Database\Eloquent\Collection;

interface DistributorServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?Distributor;

    public function store(array $data): Distributor;

    public function update(array $data, string $id): Distributor;

    public function delete(string $id): bool;
}
