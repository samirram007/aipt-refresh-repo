<?php

namespace App\Modules\BaseModules\v1\AccountLedger\Resources;

use App\Http\Resources\SuccessCollection;

class AccountLedgerCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            AccountLedgerResource::collection($resource),
            $message ?? 'AccountLedger records fetched successfully'
        );
    }
}
