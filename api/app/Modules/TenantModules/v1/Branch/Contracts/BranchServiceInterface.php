<?php

namespace App\Modules\TenantModules\v1\Branch\Contracts;

use App\Modules\TenantModules\v1\Branch\Models\Branch;
use Illuminate\Database\Eloquent\Collection;

interface BranchServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?Branch;

    public function store(array $data): Branch;

    public function update(array $data, string $id): Branch;

    public function delete(string $id): bool;
}
