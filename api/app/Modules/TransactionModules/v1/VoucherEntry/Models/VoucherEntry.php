<?php

namespace App\Modules\TransactionModules\v1\VoucherEntry\Models;

use App\Modules\BaseModules\v1\AccountLedger\Models\AccountLedger;
use App\Modules\TransactionModules\v1\Voucher\Models\Voucher;
use App\Support\TenantTransactionBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'voucher_id',
    'entry_order',
    'account_ledger_id',
    'debit',
    'credit',
    'remarks',
])]
#[Hidden([])]
class VoucherEntry extends TenantTransactionBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'voucher_entries';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'entry_order' => 'integer',
            'debit' => 'decimal:2',
            'credit' => 'decimal:2',
        ];
    }

    public function account_ledger(): BelongsTo
    {
        return $this->belongsTo(AccountLedger::class);
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }
}
