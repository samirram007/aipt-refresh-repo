<?php

namespace App\Modules\TenantModules\v1\Department\Resources;

use App\Http\Resources\SuccessResource;
use Illuminate\Http\Request;

class DepartmentResource extends SuccessResource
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
