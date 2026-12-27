<?php

namespace App\Modules\TenantModules\v1\Auth\Resources;

use Illuminate\Http\Request;
use Illuminate\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'organizationId' => $this->company_id,
            'organization' => $this->whenLoaded('organization'),
            'createdAt' => $this->created_at,
        ];
    }
}
