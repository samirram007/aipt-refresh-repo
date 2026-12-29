<?php

namespace App\Modules\CentralModule\v1\Tenant\Resources;

use App\Http\Resources\SuccessResource;
use Illuminate\Http\Request;

class TenantDomainResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tenantId' => $this->tenant_id,
            'domain' => $this->domain,
            'isPrimary' => (bool) $this->is_primary,
            'status' => $this->status,
            'verifiedAt' => $this->verified_at?->toISOString(),
            'createdAt' => $this->created_at?->toISOString(),
            'updatedAt' => $this->updated_at?->toISOString(),
        ];
    }
}
