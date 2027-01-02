<?php

namespace App\Modules\TransactionModules\v1\Taxation\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'company_id', 'tax_category', 'section_code', 'nature_of_payment', 'effective_from',
    'single_txn_threshold', 'annual_aggregate_threshold', 'rate_with_pan', 'rate_without_pan',
    'payable_ledger_id', 'receivable_ledger_id', 'is_active',
])]
#[Hidden([])]
class TdsTcsSection extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'tds_tcs_sections';

    protected function casts(): array
    {
        return [
            'effective_from' => 'date',
            'is_active' => 'boolean',
        ];
    }
}
