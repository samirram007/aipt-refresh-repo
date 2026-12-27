<?php

namespace App\Modules\CentralModule\v1\GstRegistrationType\Resources;

use App\Http\Resources\SuccessResource;
use Illuminate\Http\Request;

class GstRegistrationTypeResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'status' => $this->status,
        ];
    }
}
