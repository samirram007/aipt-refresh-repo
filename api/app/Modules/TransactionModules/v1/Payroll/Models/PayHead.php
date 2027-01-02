<?php

namespace App\Modules\TransactionModules\v1\Payroll\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'company_id', 'name', 'code', 'pay_head_type', 'calculation_type', 'formula_expression',
    'is_pf_wage', 'is_esi_wage', 'is_pt_wage', 'is_taxable', 'debit_ledger_id', 'credit_ledger_id',
    'sort_order', 'is_active',
])]
#[Hidden([])]
class PayHead extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'pay_heads';

    protected function casts(): array
    {
        return [
            'is_pf_wage' => 'boolean',
            'is_esi_wage' => 'boolean',
            'is_pt_wage' => 'boolean',
            'is_taxable' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
