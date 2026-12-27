<?php

namespace App\Modules\TenantModules\v1\VoucherCategory\Resources;

use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\VoucherType\Resources\VoucherTypeResource;
use Illuminate\Http\Request;

class VoucherCategoryResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description,
            'moduleLink' => $this->module_link,
            'status' => $this->status,
            'voucherTypes' => VoucherTypeResource::collection($this->whenLoaded('voucher_types')),
        ];
    }
}
