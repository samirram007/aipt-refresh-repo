<?php

namespace App\Modules\TenantModules\v1\Supplier\Contracts;

use App\Modules\TenantModules\v1\Supplier\Models\Supplier;
use Illuminate\Database\Eloquent\Collection;

interface SupplierServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?Supplier;

    public function store(array $data): Supplier;

    public function update(array $data, string $id): Supplier;

    public function delete(string $id): bool;
}
