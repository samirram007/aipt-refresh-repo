<?php

namespace App\Modules\TenantModules\v1\AppMaintenance\Models;

use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'name',
])]
#[Hidden([])]
class AppMaintenance extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'app_maintenances';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
