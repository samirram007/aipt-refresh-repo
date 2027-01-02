<?php

namespace App\Modules\CentralModule\v1\AppModule\Resources;

use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\AppModuleFeature\Resources\AppModuleFeatureResource;
use Illuminate\Http\Request;

class AppModuleResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'status' => $this->status,
            'description' => $this->description,
            'icon' => $this->icon,
            'features' => AppModuleFeatureResource::collection($this->whenLoaded('app_module_features')),
        ];
    }
}
