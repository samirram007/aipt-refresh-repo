<?php

namespace App\Modules\BaseModules\v1\Designation\Resources;

use App\Http\Resources\SuccessResource;
use Illuminate\Http\Request;

class DesignationResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'status' => $this->status,
        ];
    }
}
