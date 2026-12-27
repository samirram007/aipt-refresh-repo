<?php

namespace App\Modules\TenantModules\v1\VoucherClassification\Resources;

use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\VoucherType\Resources\VoucherTypeResource;
use Illuminate\Http\Request;

class VoucherClassificationResource extends SuccessResource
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
            'voucherTypeId' => $this->voucher_type_id,
            'voucherType' => new VoucherTypeResource($this->whenLoaded('voucher_type')),
        ];
    }
}
