<?php

namespace App\Modules\TenantModules\v1\Address\Models;

use App\Modules\CentralModule\v1\Country\Models\Country;
use App\Modules\TenantModules\v1\State\Models\State;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'line1',
    'line2',
    'landmark',
    'city',
    'state_id',
    'country_id',
    'postal_code',
    'latitude',
    'longitude',
    'address_type',
    'is_primary',
    'addressable_id',
    'addressable_type',
    'post_office',
    'district',
])]
#[Hidden([])]
class Address extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'addresses';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'is_primary' => 'boolean',
            // 'address_type' => AddressType::class,
        ];
    }

    protected $attributes = [
        'is_primary' => false,
    ];

    public function addressable()
    {
        return $this->morphTo();
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
