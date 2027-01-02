<?php

namespace App\Modules\TransactionModules\v1\VoucherEntry\Resources;

use App\Http\Resources\SuccessCollection;

class VoucherEntryCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            VoucherEntryResource::collection($resource),
            $message ?? 'VoucherEntry records fetched successfully'
        );
    }
}
