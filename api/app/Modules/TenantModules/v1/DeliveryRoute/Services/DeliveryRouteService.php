<?php

namespace App\Modules\TenantModules\v1\DeliveryRoute\Services;

use App\Modules\TenantModules\v1\DeliveryRoute\Contracts\DeliveryRouteServiceInterface;
use App\Modules\TenantModules\v1\DeliveryRoute\Models\DeliveryRoute;
use Illuminate\Database\Eloquent\Collection;

class DeliveryRouteService implements DeliveryRouteServiceInterface
{
    protected $resource = ['source_place', 'destination_place', 'transporter', 'rate_unit'];

    public function getAll(): Collection
    {
        return DeliveryRoute::with($this->resource)->get();
    }

    public function getById(string $id): ?DeliveryRoute
    {
        return DeliveryRoute::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): DeliveryRoute
    {
        return DeliveryRoute::create($data);
    }

    public function update(array $data, string $id): DeliveryRoute
    {
        $record = DeliveryRoute::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = DeliveryRoute::findOrFail($id);

        return $record->delete();
    }
}
