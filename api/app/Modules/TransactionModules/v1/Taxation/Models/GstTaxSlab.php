<?php

namespace App\Modules\TransactionModules\v1\Taxation\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'company_id', 'hsn_sac_id', 'stock_item_id', 'stock_group_id', 'account_ledger_id', 'taxability_type', 'effective_from',
    'min_unit_price', 'max_unit_price', 'igst_rate', 'cgst_rate', 'sgst_rate', 'cess_rate', 'cess_flat_per_unit',
    'is_reverse_charge',
])]
#[Hidden([])]
class GstTaxSlab extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'gst_tax_slabs';

    protected function casts(): array
    {
        return [
            'effective_from' => 'date',
            'is_reverse_charge' => 'boolean',
            'min_unit_price' => 'float',
            'max_unit_price' => 'float',
            'igst_rate' => 'float',
            'cgst_rate' => 'float',
            'sgst_rate' => 'float',
            'cess_rate' => 'float',
            'cess_flat_per_unit' => 'float',
        ];
    }
}
