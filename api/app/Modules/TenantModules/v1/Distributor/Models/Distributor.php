<?php

namespace App\Modules\TenantModules\v1\Distributor\Models;

use App\Modules\CentralModule\v1\GstRegistrationType\Models\GstRegistrationType;
use App\Modules\TenantModules\v1\AccountLedger\Models\AccountLedger;
use App\Modules\TenantModules\v1\Address\Models\Address;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;

#[Fillable([
    'name',
    'code',
    'gst_registration_type_id',
    'gstin',
    'pan',
    'contact_person',
    'contact_no',
    'phone',
    'email',
    'status',

])]
#[Hidden([])]
class Distributor extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'distributors';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function account_ledger(): MorphOne
    {
        return $this->morphOne(AccountLedger::class, 'ledgerable');
    }

    public function address(): MorphOne
    {
        return $this->morphOne(Address::class, 'addressable');
    }

    public function gst_registration_type(): BelongsTo
    {
        return $this->belongsTo(GstRegistrationType::class, 'gst_registration_type_id');
    }
}
