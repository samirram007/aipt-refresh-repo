<?php

namespace App\Modules\CentralModule\v1\GstRegistrationType\Models;

use App\Support\CentralBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

/**
 * GST registration type (regular, composition, unregistered and so on).
 * The rows live in the central database.
 */
#[Fillable(['name', 'status'])]
class GstRegistrationType extends CentralBaseModel
{
    use HasUuids;

    protected $table = 'gst_registration_types';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
