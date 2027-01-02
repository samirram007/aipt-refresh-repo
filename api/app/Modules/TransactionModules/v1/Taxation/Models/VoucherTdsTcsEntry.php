<?php

namespace App\Modules\TransactionModules\v1\Taxation\Models;

use App\Support\TenantTransactionBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'voucher_id', 'section_id', 'party_ledger_id', 'pan_quoted', 'base_amount', 'applied_rate',
    'tax_amount', 'challan_no', 'challan_date', 'bsr_code', 'status',
])]
#[Hidden([])]
class VoucherTdsTcsEntry extends TenantTransactionBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'voucher_tds_tcs_entries';

    protected function casts(): array
    {
        return ['challan_date' => 'date'];
    }
}
