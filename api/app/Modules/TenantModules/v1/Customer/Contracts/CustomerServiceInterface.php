<?php

namespace App\Modules\TenantModules\v1\Customer\Contracts;

use App\Modules\TenantModules\v1\Customer\Models\Customer;
use Illuminate\Database\Eloquent\Collection;

interface CustomerServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?Customer;

    public function store(array $data): Customer;

    public function update(array $data, string $id): Customer;

    public function delete(string $id): bool;
}
