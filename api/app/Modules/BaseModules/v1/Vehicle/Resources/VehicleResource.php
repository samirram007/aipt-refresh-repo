<?php

namespace App\Modules\BaseModules\v1\Vehicle\Resources;

use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\Transporter\Resources\TransporterResource;
use Illuminate\Http\Request;

class VehicleResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'transporterId' => $this->transporter_id,
            'vehicleType' => $this->vehicle_type,
            'vehicleNumber' => $this->vehicle_number,
            'capacity' => $this->capacity,
            'description' => $this->description,
            'status' => $this->status,
            'transporter' => new TransporterResource($this->whenLoaded('transporter')),
        ];
    }
}
