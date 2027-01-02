<?php

namespace App\Modules\BaseModules\v1\Auth\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'tenantId' => $this->company_id,
            'avatar' => $this->avatar,
            'avatarUrl' => $this->avatar ? '/api/v1/auth/avatar/'.$this->id : null,
            'tenant' => $this->whenLoaded('tenant'),
            'createdAt' => $this->created_at,
        ];
    }
}
