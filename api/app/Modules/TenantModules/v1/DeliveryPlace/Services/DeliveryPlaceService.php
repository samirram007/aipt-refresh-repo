<?php

namespace App\Modules\TenantModules\v1\DeliveryPlace\Services;

use App\Modules\TenantModules\v1\DeliveryPlace\Contracts\DeliveryPlaceServiceInterface;
use App\Modules\TenantModules\v1\DeliveryPlace\Models\DeliveryPlace;
use Illuminate\Database\Eloquent\Collection;

class DeliveryPlaceService implements DeliveryPlaceServiceInterface
{
    protected $resource = [];

    public function getAll(): Collection
    {
        return DeliveryPlace::with($this->resource)->get();
    }

    public function getById(string $id): ?DeliveryPlace
    {
        return DeliveryPlace::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): DeliveryPlace
    {
        return DeliveryPlace::create($data);
    }

    public function update(array $data, string $id): DeliveryPlace
    {
        $record = DeliveryPlace::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = DeliveryPlace::findOrFail($id);

        return $record->delete();
    }
}
