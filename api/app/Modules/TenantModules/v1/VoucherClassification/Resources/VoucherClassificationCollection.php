<?php

namespace App\Modules\TenantModules\v1\VoucherClassification\Resources;

use App\Http\Resources\SuccessCollection;
use Illuminate\Http\Request;

class VoucherClassificationCollection extends SuccessCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return parent::toArray($request);
    }
}
