<?php

namespace App\Modules\BaseModules\v1\StockGroup\Contracts;

use App\Modules\BaseModules\v1\StockGroup\Models\StockGroup;
use Illuminate\Database\Eloquent\Collection;

interface StockGroupServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?StockGroup;

    public function store(array $data): StockGroup;

    public function update(array $data, string $id): StockGroup;

    public function delete(string $id): bool;
}
