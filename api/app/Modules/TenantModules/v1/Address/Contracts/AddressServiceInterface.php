<?php

namespace App\Modules\TenantModules\v1\Address\Contracts;

use App\Modules\TenantModules\v1\Address\Models\Address;
use Illuminate\Database\Eloquent\Collection;

interface AddressServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?Address;

    public function store(array $data): Address;

    public function update(array $data, string $id): Address;

    public function delete(string $id): bool;
}
