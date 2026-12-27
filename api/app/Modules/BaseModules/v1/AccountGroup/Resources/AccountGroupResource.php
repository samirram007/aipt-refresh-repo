<?php

namespace App\Modules\BaseModules\v1\AccountGroup\Resources;

use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\AccountLedger\Resources\AccountLedgerCollection;
use App\Modules\BaseModules\v1\AccountNature\Resources\AccountNatureResource;
use Illuminate\Http\Request;

class AccountGroupResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'status' => $this->status,
            'description' => $this->description,
            'accountNatureId' => $this->account_nature_id,
            'accountNature' => new AccountNatureResource($this->whenLoaded('account_nature')),
            'accountLedgers' => new AccountLedgerCollection($this->whenLoaded('account_ledgers')),

        ];
    }
}
