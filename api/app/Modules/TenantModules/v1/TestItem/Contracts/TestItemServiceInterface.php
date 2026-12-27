<?php

namespace App\Modules\TenantModules\v1\TestItem\Contracts;

use App\Modules\TenantModules\v1\TestItem\Models\TestItem;
use Illuminate\Database\Eloquent\Collection;

interface TestItemServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?TestItem;

    public function store(array $data): TestItem;

    public function update(array $data, string $id): TestItem;

    public function delete(string $id): bool;
}
