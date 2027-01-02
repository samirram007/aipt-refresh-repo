<?php

namespace App\Modules\TransactionModules\v1\Taxation\Models;

use App\Support\TenantTransactionBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'voucher_id', 'stock_item_id', 'account_ledger_id', 'hsn_sac_code', 'taxability_type',
    'taxable_value', 'igst_rate', 'igst_amount', 'cgst_rate', 'cgst_amount', 'sgst_rate', 'sgst_amount',
    'cess_rate', 'cess_amount', 'is_reverse_charge', 'itc_eligibility',
])]
#[Hidden([])]
class VoucherTaxLine extends TenantTransactionBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'voucher_tax_lines';

    protected function casts(): array
    {
        return ['is_reverse_charge' => 'boolean'];
    }
}
