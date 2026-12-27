<?php

namespace App\Modules\TenantTransactional\v1\VoucherParty\Models;

use App\Modules\CentralModule\v1\GstRegistrationType\Models\GstRegistrationType;
use App\Modules\CentralModule\v1\Country\Models\Country;
use App\Modules\TenantModules\v1\State\Models\State;
use App\Modules\TenantTransactional\v1\Voucher\Models\Voucher;
use App\Support\TenantTransactionBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'voucher_id',
    'name',
    'mailing_name',
    'line1',
    'line2',
    'line3',
    'address',
    'state_id',
    'country_id',
    'gst_registration_type_id',
    'gstin',
    'place_of_supply_state_id',

])]
#[Hidden([])]
class VoucherParty extends TenantTransactionBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'voucher_parties';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function place_of_supply_state(): BelongsTo
    {
        return $this->belongsTo(State::class, 'place_of_supply_state_id');
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function gst_registration_type(): BelongsTo
    {
        return $this->belongsTo(GstRegistrationType::class, 'gst_registration_type_id');
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class, 'voucher_id');
    }
}
