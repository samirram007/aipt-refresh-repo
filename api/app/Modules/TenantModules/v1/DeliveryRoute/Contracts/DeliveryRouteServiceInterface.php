<?php

namespace App\Modules\TenantModules\v1\DeliveryRoute\Contracts;

use App\Modules\TenantModules\v1\DeliveryRoute\Models\DeliveryRoute;
use Illuminate\Database\Eloquent\Collection;

interface DeliveryRouteServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?DeliveryRoute;

    public function store(array $data): DeliveryRoute;

    public function update(array $data, string $id): DeliveryRoute;

    public function delete(string $id): bool;
}
