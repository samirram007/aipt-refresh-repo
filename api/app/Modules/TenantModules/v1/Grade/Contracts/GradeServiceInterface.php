<?php

namespace App\Modules\TenantModules\v1\Grade\Contracts;

use App\Modules\TenantModules\v1\Grade\Models\Grade;
use Illuminate\Database\Eloquent\Collection;

interface GradeServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?Grade;

    public function store(array $data): Grade;

    public function update(array $data, string $id): Grade;

    public function delete(string $id): bool;
}
