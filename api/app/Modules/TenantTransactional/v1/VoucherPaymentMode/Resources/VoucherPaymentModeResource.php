<?php

namespace App\Modules\TenantTransactional\v1\VoucherPaymentMode\Resources;

use App\Http\Resources\SuccessResource;
use Illuminate\Http\Request;

class VoucherPaymentModeResource extends SuccessResource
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
