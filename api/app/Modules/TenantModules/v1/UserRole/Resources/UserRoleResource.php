<?php

namespace App\Modules\TenantModules\v1\UserRole\Resources;

use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\Role\Resources\RoleResource;
use App\Modules\TenantModules\v1\User\Resources\UserResource;
use Illuminate\Http\Request;

class UserRoleResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'userId' => $this->user_id,
            'roleId' => $this->role_id,
            'user' => UserResource::make($this->whenLoaded('user')),
            'role' => RoleResource::make($this->whenLoaded('role')),
        ];
    }
}
