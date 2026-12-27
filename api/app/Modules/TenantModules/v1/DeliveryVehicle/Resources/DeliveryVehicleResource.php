<?php

namespace App\Modules\TenantModules\v1\DeliveryVehicle\Resources;

use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\Transporter\Resources\TransporterResource;
use Illuminate\Http\Request;

class DeliveryVehicleResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'transporterId' => $this->transporter_id,
            'vehicleNumber' => $this->vehicle_number,
            'vehicleType' => $this->vehicle_type,
            'capacity' => $this->capacity,
            'driverName' => $this->driver_name,
            'driverContact' => $this->driver_contact,
            'status' => $this->status,
            'transporter' => new TransporterResource($this->whenLoaded('transporter')),
        ];
    }
}
