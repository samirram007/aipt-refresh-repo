<?php

namespace App\Modules\TenantTransactional\v1\StockJournal\Models;

use App\Modules\TenantTransactional\v1\StockJournalEntry\Models\StockJournalEntry;
use App\Modules\TenantTransactional\v1\Voucher\Models\Voucher;
use App\Support\TenantTransactionBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'journal_no',
    'journal_date',
    'type',
    'remarks',

])]
#[Hidden([])]
class StockJournal extends TenantTransactionBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'stock_journals';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('default_order', function (Builder $builder) {
            $builder
                ->orderBy('journal_date', 'desc')
                ->orderBy('journal_no', 'asc');
        });
    }

    public function stock_journal_entries(): HasMany
    {
        return $this->hasMany(StockJournalEntry::class, 'stock_journal_id');
    }

    public function voucher(): HasOne
    {
        return $this->hasOne(Voucher::class, 'stock_journal_id', 'id');
    }
}
