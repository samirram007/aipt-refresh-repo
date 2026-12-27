<?php

namespace App\Modules\TenantModules\v1\Vendor\Contracts;

use App\Modules\TenantModules\v1\Vendor\Models\Vendor;
use Illuminate\Database\Eloquent\Collection;

interface VendorServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?Vendor;

    public function store(array $data): Vendor;

    public function update(array $data, string $id): Vendor;

    public function delete(string $id): bool;
}
