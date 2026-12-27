<?php

namespace App\Modules\TenantModules\v1\DeliveryPlace\Resources;

use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\Address\Resources\AddressResource;
use Illuminate\Http\Request;

class DeliveryPlaceResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'placeType' => $this->place_type,
            'isActive' => $this->is_active,
            'status' => $this->status,
            'remarks' => $this->remarks,
            'address' => new AddressResource($this->whenLoaded('address')),

        ];
    }
}
