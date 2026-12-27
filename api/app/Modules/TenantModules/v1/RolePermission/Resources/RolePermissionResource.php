<?php

namespace App\Modules\TenantModules\v1\RolePermission\Resources;

use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\AppModuleFeature\Resources\AppModuleFeatureResource;
use App\Modules\TenantModules\v1\Role\Resources\RoleResource;
use Illuminate\Http\Request;

class RolePermissionResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'roleId' => $this->role_id,
            'appModuleFeatureId' => $this->app_module_feature_id,
            'isAllowed' => $this->is_allowed,
            'role' => RoleResource::make($this->whenLoaded('role')),
            'appModuleFeature' => AppModuleFeatureResource::make($this->whenLoaded('feature')),

        ];
    }
}
