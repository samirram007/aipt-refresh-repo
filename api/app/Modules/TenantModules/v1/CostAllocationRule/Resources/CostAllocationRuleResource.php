<?php

namespace App\Modules\TenantModules\v1\CostAllocationRule\Resources;

use App\Http\Resources\SuccessResource;
use Illuminate\Http\Request;

class CostAllocationRuleResource extends SuccessResource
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
