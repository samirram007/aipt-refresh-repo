<?php

namespace App\Modules\TransactionModules\v1\Payroll\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'company_id', 'tax_type', 'state_name', 'effective_from', 'min_amount', 'max_amount',
    'tax_rate_percent', 'flat_tax_amount', 'wage_ceiling',
])]
#[Hidden([])]
class StatutoryTaxSlab extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'statutory_tax_slabs';

    protected function casts(): array
    {
        return ['effective_from' => 'date'];
    }
}
