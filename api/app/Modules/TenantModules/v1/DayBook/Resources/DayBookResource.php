<?php

namespace App\Modules\TenantModules\v1\DayBook\Resources;

use App\Modules\TenantTransactional\v1\Voucher\Resources\VoucherResource;
use Illuminate\Http\Request;

class DayBookResource extends VoucherResource
{
    public function toArray(Request $request): array
    {
        return VoucherResource::toArray($request);
    }
}
