<?php

namespace App\Modules\TransactionModules\v1\Payroll\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'payroll_run_id', 'employee_id', 'paid_days', 'lop_days', 'gross_earnings', 'total_deductions',
    'net_pay', 'employer_contributions', 'payment_status', 'disbursed_by', 'disbursed_at', 'disbursement_voucher_id',
])]
#[Hidden([])]
class Payslip extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'payslips';

    protected function casts(): array
    {
        return ['disbursed_at' => 'datetime'];
    }

    public function items(): HasMany
    {
        return $this->hasMany(PayslipItem::class, 'payslip_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function payrollRun(): BelongsTo
    {
        return $this->belongsTo(PayrollRun::class, 'payroll_run_id');
    }
}
