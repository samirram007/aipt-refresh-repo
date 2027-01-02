<?php

namespace App\Modules\TransactionModules\v1\Payroll\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['payslip_id', 'pay_head_id', 'pay_head_type', 'computed_amount'])]
#[Hidden([])]
class PayslipItem extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'payslip_items';

    protected function casts(): array
    {
        return [
            'computed_amount' => 'decimal:2',
        ];
    }

    public function payHead(): BelongsTo
    {
        return $this->belongsTo(PayHead::class, 'pay_head_id');
    }

    public function payslip(): BelongsTo
    {
        return $this->belongsTo(Payslip::class, 'payslip_id');
    }
}
