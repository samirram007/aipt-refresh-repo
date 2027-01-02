<?php

namespace App\Modules\TransactionModules\v1\VoucherReference\Models;

use App\Modules\TransactionModules\v1\Voucher\Models\Voucher;
use App\Support\TenantTransactionBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'voucher_id',
    'ref_voucher_id',
    'type',
    'referenced_voucher_id',
    'reference_type',
    'reference_name',
    'amount',

])]
#[Hidden([])]
class VoucherReference extends TenantTransactionBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'voucher_references';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class, 'voucher_id', 'id');
    }

    public function reference_voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class, 'ref_voucher_id', 'id');
    }
}
