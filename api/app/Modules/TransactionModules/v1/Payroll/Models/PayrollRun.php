<?php

namespace App\Modules\TransactionModules\v1\Payroll\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'company_id', 'pay_period', 'period_start_date', 'period_end_date', 'status', 'total_gross',
    'total_deductions', 'total_net_pay', 'total_employer_contrib', 'payroll_voucher_id', 'payment_voucher_id',
    'processed_by', 'processed_at', 'approved_by', 'approved_at', 'finalized_by', 'finalized_at',
    'voided_by', 'voided_at', 'void_reason',
])]
#[Hidden([])]
class PayrollRun extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'payroll_runs';

    protected function casts(): array
    {
        return [
            'period_start_date' => 'date',
            'period_end_date' => 'date',
            'processed_at' => 'datetime',
            'approved_at' => 'datetime',
            'finalized_at' => 'datetime',
            'voided_at' => 'datetime',
        ];
    }

    public function payslips(): HasMany
    {
        return $this->hasMany(Payslip::class, 'payroll_run_id');
    }
}
