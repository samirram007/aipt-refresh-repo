<?php

namespace App\Modules\TenantTransactional\v1\VoucherNo\Models;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\TenantModules\v1\Branch\Models\Branch;
use App\Modules\TenantModules\v1\FiscalYear\Models\FiscalYear;
use App\Modules\TenantModules\v1\VoucherType\Models\VoucherType;
use App\Support\TenantTransactionBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'prefix',
    'voucher_type_id',
    'company_id',
    'branch_id',
    'fiscal_year_id',
    'starting_no',
    'current_no',

])]
#[Hidden([
    // Add any attributes you want to hide from JSON representations
])]
class VoucherNo extends TenantTransactionBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'voucher_nos';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    protected $appends = [
        // Add any accessors you want to append to JSON representations
    ];

    public function voucher_type(): BelongsTo
    {
        return $this->belongsTo(VoucherType::class, 'voucher_type_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function fiscal_year(): BelongsTo
    {
        return $this->belongsTo(FiscalYear::class, 'fiscal_year_id');
    }

    public function getVoucherNoAttribute()
    {
        return $this->prefix.str_pad($this->current_no + 1, 6, '0', STR_PAD_LEFT);
    }
}
