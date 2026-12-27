<?php

namespace App\Modules\TenantModules\v1\Holiday\Contracts;

use App\Modules\TenantModules\v1\Holiday\Models\Holiday;
use Illuminate\Database\Eloquent\Collection;

interface HolidayServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?Holiday;

    public function store(array $data): Holiday;

    public function update(array $data, string $id): Holiday;

    public function delete(string $id): bool;
}
