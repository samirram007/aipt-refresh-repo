<?php

namespace App\Modules\TenantModules\v1\Shift\Contracts;

use App\Modules\TenantModules\v1\Shift\Models\Shift;
use Illuminate\Database\Eloquent\Collection;

interface ShiftServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?Shift;

    public function store(array $data): Shift;

    public function update(array $data, string $id): Shift;

    public function delete(string $id): bool;
}
