<?php

namespace App\Modules\TenantModules\v1\DayBook\Contracts;

use App\Modules\TenantModules\v1\DayBook\Models\DayBook;
use Illuminate\Database\Eloquent\Collection;

interface DayBookServiceInterface
{
    public function getAll(): Collection;

    public function dayBooksSelf(): Collection;

    public function getById(string $id): ?DayBook;

    public function store(array $data): DayBook;

    public function update(array $data, string $id): DayBook;

    public function delete(string $id): bool;
}
