<?php

namespace App\Modules\TenantModules\v1\Customer\Resources;

use App\Http\Resources\SuccessResource;
use Illuminate\Http\Request;

class CustomerResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
