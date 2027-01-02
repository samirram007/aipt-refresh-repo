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
use Illuminate\Database\Eloquent\Relations\Relation;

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

    /**
     * Morph aliases that represent a party ledger.
     *
     * @var array<int, string>
     */
    public const PARTY_LEDGER_ALIASES = [
        'customer', 'supplier', 'distributor', 'transporter', 'employee', 'vendor', 'agent',
    ];

    /**
     * Stored type values for party ledgers (aliases and legacy class names).
     *
     * @return array<int, string>
     */
    public static function partyLedgerTypeValues(): array
    {
        $classes = array_map(
            fn (string $alias) => (string) (Relation::getMorphedModel($alias) ?? ''),
            self::PARTY_LEDGER_ALIASES
        );

        return array_values(array_unique(array_merge(self::PARTY_LEDGER_ALIASES, array_filter($classes))));
    }

    public function isPartyLedger(): bool
    {
        $type = (string) $this->ledgerable_type;

        if ($type === '') {
            return false;
        }

        return in_array($type, self::partyLedgerTypeValues(), true)
            || in_array(strtolower(class_basename($type)), self::PARTY_LEDGER_ALIASES, true);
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
