<?php

namespace App\Modules\TenantModules\v1\DistributorBook\Resources;

use App\Http\Resources\SuccessResource;
use Illuminate\Http\Request;

class DistributorBookResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'debit' => $this->debit,
            'credit' => $this->credit,
            'balance' => $this->net_balance,

        ];
    }
}
