<?php

namespace App\Modules\CentralModule\v1\UniqueQuantityCode\Models;

use App\Enums\QuantityType;
use App\Support\CentralBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

#[Fillable(['name', 'code', 'quantity_type', 'description', 'status', 'icon'])]
class UniqueQuantityCode extends CentralBaseModel
{
    use HasUuids;

    protected $table = 'unique_quantity_codes';

    protected function casts(): array
    {
        return [
            'quantity_type' => QuantityType::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
