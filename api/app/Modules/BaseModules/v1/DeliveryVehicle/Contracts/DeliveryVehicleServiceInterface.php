<?php

namespace App\Modules\BaseModules\v1\DeliveryVehicle\Contracts;

use App\Modules\BaseModules\v1\DeliveryVehicle\Models\DeliveryVehicle;
use Illuminate\Database\Eloquent\Collection;

interface DeliveryVehicleServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?DeliveryVehicle;

    public function store(array $data): DeliveryVehicle;

    public function update(array $data, string $id): DeliveryVehicle;

    public function delete(string $id): bool;
}
