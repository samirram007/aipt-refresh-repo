<?php

namespace App\Modules\TenantModules\v1\DeliveryPlace\Contracts;

use App\Modules\TenantModules\v1\DeliveryPlace\Models\DeliveryPlace;
use Illuminate\Database\Eloquent\Collection;

interface DeliveryPlaceServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?DeliveryPlace;

    public function store(array $data): DeliveryPlace;

    public function update(array $data, string $id): DeliveryPlace;

    public function delete(string $id): bool;
}
