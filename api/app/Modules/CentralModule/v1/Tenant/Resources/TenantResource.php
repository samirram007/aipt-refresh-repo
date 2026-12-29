<?php

namespace App\Modules\CentralModule\v1\Tenant\Resources;

use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\Company\Resources\CompanyResource;
use Illuminate\Http\Request;

class TenantResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'domain' => $this->domain,
            'createdAt' => $this->created_at?->toISOString(),
            'updatedAt' => $this->updated_at?->toISOString(),
            'companies' => CompanyResource::collection($this->whenLoaded('companies')),
        ];
    }
}
