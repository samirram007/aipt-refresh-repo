<?php

namespace App\Modules\CentralModule\v1\AppModuleFeature\Resources;

use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\RolePermission\Resources\RolePermissionResource;
use App\Modules\CentralModule\v1\AppModule\Resources\AppModuleResource;
use Illuminate\Http\Request;

class AppModuleFeatureResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'status' => $this->status,
            'description' => $this->description,
            'action' => $this->action,
            'icon' => $this->icon,
            'appModuleId' => $this->app_module_id,
            'appModule' => AppModuleResource::make($this->whenLoaded('module')),
            'rolePermission' => $this->when(
                $this->relationLoaded('role_permissions'),
                fn () => RolePermissionResource::make($this->role_permissions->first())
            ),
            'rolePermissions' => RolePermissionResource::collection($this->whenLoaded('role_permissions')),
        ];
    }
}
