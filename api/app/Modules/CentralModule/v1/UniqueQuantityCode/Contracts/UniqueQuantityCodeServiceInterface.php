<?php

namespace App\Modules\CentralModule\v1\UniqueQuantityCode\Contracts;

use App\Modules\CentralModule\v1\UniqueQuantityCode\Models\UniqueQuantityCode;
use Illuminate\Database\Eloquent\Collection;

interface UniqueQuantityCodeServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?UniqueQuantityCode;

    public function store(array $data): UniqueQuantityCode;

    public function update(array $data, string $id): UniqueQuantityCode;

    public function delete(string $id): bool;
}
