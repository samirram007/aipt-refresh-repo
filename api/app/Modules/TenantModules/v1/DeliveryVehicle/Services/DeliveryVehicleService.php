<?php

namespace App\Modules\TenantModules\v1\DeliveryVehicle\Services;

use App\Modules\TenantModules\v1\DeliveryVehicle\Contracts\DeliveryVehicleServiceInterface;
use App\Modules\TenantModules\v1\DeliveryVehicle\Models\DeliveryVehicle;
use Illuminate\Database\Eloquent\Collection;

class DeliveryVehicleService implements DeliveryVehicleServiceInterface
{
    protected $resource = ['transporter'];

    public function getAll(): Collection
    {
        // dd('calledtttt');
        return DeliveryVehicle::with($this->resource)->get();
    }

    public function getById(string $id): ?DeliveryVehicle
    {
        return DeliveryVehicle::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): DeliveryVehicle
    {
        return DeliveryVehicle::create($data);
    }

    public function update(array $data, string $id): DeliveryVehicle
    {
        $record = DeliveryVehicle::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = DeliveryVehicle::findOrFail($id);

        return $record->delete();
    }
}
