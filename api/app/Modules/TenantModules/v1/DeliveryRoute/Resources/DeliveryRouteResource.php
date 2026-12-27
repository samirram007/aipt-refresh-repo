<?php

namespace App\Modules\TenantModules\v1\DeliveryRoute\Resources;

use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\DeliveryPlace\Resources\DeliveryPlaceResource;
use App\Modules\TenantModules\v1\StorageUnit\Resources\StorageUnitResource;
use App\Modules\TenantModules\v1\StorageUnit\Resources\StorageUnitResource;
use App\Modules\TenantModules\v1\Transporter\Resources\TransporterResource;
use Illuminate\Http\Request;

class DeliveryRouteResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'transporterId' => $this->transporter_id,
            'sourcePlaceId' => $this->source_place_id,
            'destinationPlaceId' => $this->destination_place_id,
            'distanceKm' => $this->distance_km,
            'estimatedTimeInMinutes' => $this->estimated_time_in_minutes,
            'rate' => $this->rate,
            'rateUnitId' => $this->rate_unit_id,
            'vehicleNo' => $this->vehicle_no,
            'transporter' => TransporterResource::make($this->whenLoaded('transporter')),
            'rateUnit' => StorageUnitResource::make($this->whenLoaded('rate_unit')),
            'sourcePlace' => new StorageUnitResource($this->whenLoaded('source_place')),
            'destinationPlace' => new DeliveryPlaceResource($this->whenLoaded('destination_place')),
        ];
    }
}
