<?php

namespace App\Modules\TenantModules\v1\StockItemBatch\Contracts;

use App\Modules\TenantModules\v1\StockItemBatch\Models\StockItemBatch;
use Illuminate\Database\Eloquent\Collection;

interface StockItemBatchServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?StockItemBatch;

    public function store(array $data): StockItemBatch;

    public function update(array $data, string $id): StockItemBatch;

    public function delete(string $id): bool;
}
