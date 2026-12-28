<?php

namespace App\Modules\BaseModules\v1\Setting\Models;

use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'property',
    'value',
])]
#[Hidden([])]
class Setting extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'settings';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
