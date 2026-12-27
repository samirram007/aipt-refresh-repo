<?php

namespace App\Modules\TenantModules\v1\Uqc\Contracts;

use App\Modules\TenantModules\v1\Uqc\Models\Uqc;
use Illuminate\Database\Eloquent\Collection;

interface UqcServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?Uqc;

    public function store(array $data): Uqc;

    public function update(array $data, string $id): Uqc;

    public function delete(string $id): bool;
}
