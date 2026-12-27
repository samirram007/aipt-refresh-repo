<?php

namespace App\Modules\TenantTransactional\v1\Voucher\Resources;

use App\Http\Resources\SuccessResource;
use Illuminate\Http\Request;

class PartyLedgerResource extends SuccessResource
{
    public function toArray(Request $request): array
    {

        $data = [
            'id' => $this['id'],
            'name' => $this['name'],
            'code' => $this['code'],
            'ledgerableId' => $this['ledgerable_id'],
            'ledgerableType' => $this['ledgerable_type'],
            'currentBalance' => $this['current_balance'],
        ];

        return $data;
    }
}
