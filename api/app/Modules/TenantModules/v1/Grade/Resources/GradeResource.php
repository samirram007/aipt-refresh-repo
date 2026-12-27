<?php

namespace App\Modules\TenantModules\v1\Grade\Resources;

use App\Http\Resources\SuccessResource;
use Illuminate\Http\Request;

class GradeResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description,
            'status' => $this->status,
        ];
    }
}
