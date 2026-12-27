<?php

namespace App\Modules\CentralModule\v1\Currency\Models;

use App\Support\CentralBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'name',
    'code',
    'symbol',
    'country',
    'exchange_rate',
    'decimal_places',
    'status',
    'format',
    'thousands_separator',
    'decimal_separator',
    'symbol_position',
])]
#[Hidden([])]
class Currency extends CentralBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'currencies';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',

        ];
    }
}
