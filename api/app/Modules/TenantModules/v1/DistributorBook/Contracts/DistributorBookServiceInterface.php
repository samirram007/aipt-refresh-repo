<?php

namespace App\Modules\TenantModules\v1\DistributorBook\Contracts;

use App\Modules\TenantModules\v1\DistributorBook\Models\DistributorBook;
use Illuminate\Database\Eloquent\Collection;

interface DistributorBookServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?Collection;

    public function store(array $data): DistributorBook;

    public function update(array $data, string $id): DistributorBook;

    public function delete(string $id): bool;
}
