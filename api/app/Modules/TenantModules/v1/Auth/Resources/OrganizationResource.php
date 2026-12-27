<?php

namespace App\Modules\TenantModules\v1\Auth\Resources;

use Illuminate\Http\Request;
use Illuminate\Resources\Json\JsonResource;

class OrganizationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'subdomain' => $this->subdomain,
            'tenantDatabase' => $this->tenant_database,
            'schemaName' => $this->schema_name,
            'plan' => $this->plan,
            'status' => $this->status,
            'fiscalYear' => $this->fiscal_year,
            'ownerName' => $this->owner_name,
            'ownerEmail' => $this->owner_email,
            'createdAt' => $this->created_at,
        ];
    }
}
