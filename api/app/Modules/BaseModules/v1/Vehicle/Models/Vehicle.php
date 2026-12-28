<?php

namespace App\Modules\BaseModules\v1\Vehicle\Models;

use App\Modules\BaseModules\v1\Transporter\Models\Transporter;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'transporter_id',
    'vehicle_type',
    'vehicle_number',
    'capacity',
    'description',
    'status',
])]
#[Hidden([])]
class Vehicle extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'vehicles';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function transporter()
    {
        return $this->belongsTo(Transporter::class, 'transporter_id');
    }
}
