<?php

namespace App\Modules\CentralModule\v1\HsnSacCode\Models;

use App\Support\CentralBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

/**
 * HSN or SAC code with its GST defaults. The rows live in the central database.
 */
#[Fillable([
    'code',
    'description',
    'status',
    'type',
    'gst_slab_id',
    'gst_category_id',
    'gst_type',
    'is_gst_inclusive',
])]
class HsnSacCode extends CentralBaseModel
{
    use HasUuids;

    protected $table = 'hsn_sac_codes';

    protected function casts(): array
    {
        return [
            'is_gst_inclusive' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
