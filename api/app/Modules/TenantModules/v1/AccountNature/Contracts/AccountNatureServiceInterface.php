<?php

namespace App\Modules\TenantModules\v1\AccountNature\Contracts;

use App\Modules\TenantModules\v1\AccountNature\Models\AccountNature;
use Illuminate\Database\Eloquent\Collection;

interface AccountNatureServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?AccountNature;

    public function store(array $data): AccountNature;

    public function update(array $data, string $id): AccountNature;

    public function delete(string $id): bool;
}
