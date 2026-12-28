<?php

namespace App\Modules\BaseModules\v1\AccountLedger\Models;

use App\Modules\BaseModules\v1\AccountGroup\Models\AccountGroup;
use App\Modules\BaseModules\v1\AccountNature\Models\AccountNature;
use App\Modules\TransactionModules\v1\VoucherEntry\Models\VoucherEntry;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable([
    'name',
    'code',
    'account_group_id',
    'description',
    'status',
    'icon',
    'is_primary',
    'ledgerable_id',
    'ledgerable_type',
])]
#[Hidden([])]
class AccountLedger extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'account_ledgers';

    public static function ledgerNameExists(string $name): bool
    {
        $query = static::query()->where('name', $name);
        // dd($query->exists());

        return $query->exists();
    }

    public function account_group()
    {
        return $this->belongsTo(AccountGroup::class);
    }

    public function voucher_entries(): HasMany
    {
        return $this->hasMany(VoucherEntry::class, 'account_ledger_id', 'id');
    }

    public function ledgerable(): MorphTo
    {
        return $this->morphTo();
    }

    public function account_nature(): HasOneThrough
    {
        return $this->hasOneThrough(
            AccountNature::class,     // Final related model
            AccountGroup::class,    // Intermediate model
            'id',                   // Foreign key on AccountGroup (local key on AccountLedger points to this)
            'id',                   // Foreign key on AccountType (local key on AccountGroup points to this)
            'account_group_id',     // Foreign key on AccountLedger
            'account_nature_id'       // Foreign key on AccountGroup
        );
    }
}
