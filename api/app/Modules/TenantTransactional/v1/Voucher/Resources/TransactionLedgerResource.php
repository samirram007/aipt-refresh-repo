<?php

namespace App\Modules\TenantTransactional\v1\Voucher\Resources;

use App\Http\Resources\SuccessResource;
use Illuminate\Http\Request;

class TransactionLedgerResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        // dd($this);
        $data = [
            'id' => $this['id'],
            'name' => $this['name'],
            'code' => $this['code'],
            'accountGroupId' => $this['account_group_id'],
            'currentBalance' => $this['current_balance'],
        ];

        return $data;
    }
}
// function array_keys_to_camel_case(array $array): array
// {
//     return collect($array)->mapWithKeys(fn($value, $key) => [Str::camel($key) => $value])->all();
// }
