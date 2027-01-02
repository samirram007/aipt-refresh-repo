<?php

namespace App\Modules\TransactionModules\v1\VoucherEntry\Resources;

use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\AccountLedger\Resources\AccountLedgerResource;
use Illuminate\Http\Request;

class VoucherEntryResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'voucherId' => $this->voucher_id,
            'entryOrder' => $this->entry_order,
            'accountLedgerId' => $this->account_ledger_id,
            'debit' => $this->debit,
            'credit' => $this->credit,
            'amount' => round(max((float) $this->debit, (float) $this->credit), 2),
            'remarks' => $this->remarks,
            'accountLedger' => AccountLedgerResource::make($this->whenLoaded('account_ledger')),
        ];
    }
}
