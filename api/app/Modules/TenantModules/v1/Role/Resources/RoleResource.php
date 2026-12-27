<?php

namespace App\Modules\TenantModules\v1\Role\Resources;

use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\RolePermission\Resources\RolePermissionResource;
use Illuminate\Http\Request;

class RoleResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'status' => $this->status,
            'permissions' => RolePermissionResource::collection($this->whenLoaded('permissions')),
        ];

        return $data;
    }
}
