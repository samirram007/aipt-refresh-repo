<?php

namespace App\Modules\TenantModules\v1\StockItemSerial\Contracts;

use App\Modules\TenantModules\v1\StockItemSerial\Models\StockItemSerial;
use Illuminate\Database\Eloquent\Collection;

interface StockItemSerialServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?StockItemSerial;

    public function store(array $data): StockItemSerial;

    public function update(array $data, string $id): StockItemSerial;

    public function delete(string $id): bool;
}
