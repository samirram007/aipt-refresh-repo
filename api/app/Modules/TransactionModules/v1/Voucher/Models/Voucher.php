<?php

namespace App\Modules\TransactionModules\v1\Voucher\Models;

use App\Modules\BaseModules\v1\FiscalYear\Models\FiscalYear;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherClass;
use App\Modules\BaseModules\v1\VoucherType\Models\VoucherType;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\TransactionModules\v1\StockJournal\Models\StockJournal;
use App\Modules\TransactionModules\v1\VoucherDispatchDetail\Models\VoucherDispatchDetail;
use App\Modules\TransactionModules\v1\VoucherEntry\Models\VoucherEntry;
use App\Modules\TransactionModules\v1\VoucherParty\Models\VoucherParty;
use App\Modules\TransactionModules\v1\VoucherReference\Models\VoucherReference;
use App\Support\TenantTransactionBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'voucher_no',
    'voucher_date',
    'reference_no',
    'reference_date',
    'voucher_type_id',
    'voucher_class_id',
    'remarks',
    'status',
    'fiscal_year_id',
    'company_id',
    'stock_journal_id',
    'module',
    'is_effecting',
    'is_optional',
    'effects_account',
    'effects_stock',
    'classification_id',
    'party_ledger_id',
    'total_amount',
    'is_cancelled',
])]
#[Hidden([])]
class Voucher extends TenantTransactionBaseModel
{
    use Blameable;
    use HasFactory, HasUuids;

    protected $table = 'vouchers';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'voucher_date' => 'date',
            'reference_date' => 'date',
            'is_effecting' => 'boolean',
            'is_optional' => 'boolean',
            'effects_account' => 'boolean',
            'effects_stock' => 'boolean',
            'is_cancelled' => 'boolean',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('default_order', function (Builder $builder) {
            $builder
                ->orderBy('voucher_date', 'desc')
                ->orderBy('voucher_no', 'desc');
        });
    }

    public function stock_journal(): BelongsTo
    {
        return $this->belongsTo(StockJournal::class);
    }

    public function voucher_type(): BelongsTo
    {
        return $this->belongsTo(VoucherType::class);
    }

    public function voucher_class(): BelongsTo
    {
        return $this->belongsTo(VoucherClass::class, 'voucher_class_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function fiscal_year(): BelongsTo
    {
        return $this->belongsTo(FiscalYear::class);
    }

    public function voucher_entries(): HasMany
    {
        return $this->hasMany(VoucherEntry::class);
    }

    public function voucher_party(): HasOne
    {
        return $this->hasOne(VoucherParty::class, 'voucher_id');
    }

    public function voucher_dispatch_detail(): HasOne
    {
        return $this->hasOne(VoucherDispatchDetail::class, 'voucher_id');
    }

    protected $appends = ['party_ledger', 'transaction_ledger', 'amount', 'payment_status'];

    public function voucher_references(): HasMany
    {
        return $this->hasMany(VoucherReference::class, 'voucher_id', 'id');
    }

    public function referenced_by(): HasMany
    {
        return $this->hasMany(VoucherReference::class, 'ref_voucher_id', 'id');
    }

    public function getPartyLedgerAttribute()
    {
        if (! isset($this->relations['party_ledger'])) {
            return null;
        }

        return $this->relations['party_ledger'];
    }

    public function getTransactionLedgerAttribute()
    {
        if (! isset($this->relations['transaction_ledger'])) {
            return null;
        }

        return $this->relations['transaction_ledger'];
    }

    public function getAmountAttribute()
    {
        if (! isset($this->relations['amount'])) {
            return $this->voucher_entries->sum(fn ($entry) => $entry->debit ?: $entry->credit ?: 0);
        }

        return $this->relations['amount'];
    }

    public function getPaymentStatusAttribute()
    {
        $paymentReference = $this->referenced_by()->whereIn('type', ['payment', 'freight_payment'])->get();
        $paymentVouchersIds = $paymentReference->pluck('voucher_id')->toArray();
        // \Log::info($paymentVouchersIds);
        $paymentVouchers = Voucher::whereIn('id', $paymentVouchersIds)->get();

        $totalPaidAmount = $paymentVouchers->sum(fn ($voucher) => $voucher->amount);
        // \Log::info([$this->id, $totalPaidAmount]);
        // return $totalPaidAmount;
        if ($totalPaidAmount >= $this->amount) {
            return 'paid';
        } elseif ($totalPaidAmount > 0) {
            return 'partially_paid';
        } else {
            return 'unpaid';
        }
    }
}
