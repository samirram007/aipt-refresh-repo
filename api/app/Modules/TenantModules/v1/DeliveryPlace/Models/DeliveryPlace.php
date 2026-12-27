<?php

namespace App\Modules\TenantModules\v1\DeliveryPlace\Models;

use App\Modules\TenantModules\v1\Address\Models\Address;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphOne;

#[Fillable([
    'name',
    'code',
    'place_type',
    'is_active',
    'remarks',
])]
#[Hidden([])]
class DeliveryPlace extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'delivery_places';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    protected $appends = [
        'status',
    ];

    // order by name ascending
    protected static function booted()
    {
        static::addGlobalScope('order', function ($query) {
            $query->orderBy('name', 'asc');
        });
    }

    public function address(): MorphOne
    {
        return $this->morphOne(Address::class, 'addressable');
    }

    public function getStatusAttribute(): string
    {
        return $this->is_active ? 'active' : 'inactive';
    }
}
