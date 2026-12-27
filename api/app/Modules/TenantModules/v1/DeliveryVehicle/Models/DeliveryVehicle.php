<?php

namespace App\Modules\TenantModules\v1\DeliveryVehicle\Models;

use App\Modules\TenantModules\v1\Transporter\Models\Transporter;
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
    'driver_name',
    'driver_contact',
    'description',
    'status',

])]
#[Hidden([])]
class DeliveryVehicle extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'delivery_vehicles';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function transporter()
    {
        return $this->belongsTo(Transporter::class, 'transporter_id', 'id');
    }
}
