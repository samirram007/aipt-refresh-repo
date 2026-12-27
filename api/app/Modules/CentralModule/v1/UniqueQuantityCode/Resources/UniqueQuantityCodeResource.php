<?php

namespace App\Modules\CentralModule\v1\UniqueQuantityCode\Resources;

use App\Http\Resources\SuccessResource;
use Illuminate\Http\Request;

class UniqueQuantityCodeResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description,
            'status' => $this->status,
            'icon' => $this->icon,
            'quantityType' => $this->quantity_type?->value,

        ];
    }
}
