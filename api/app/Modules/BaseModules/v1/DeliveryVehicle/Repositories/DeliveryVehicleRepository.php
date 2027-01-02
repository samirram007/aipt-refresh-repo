<?php

namespace App\Modules\BaseModules\v1\DeliveryVehicle\Repositories;

use App\Modules\BaseModules\v1\DeliveryVehicle\Contracts\DeliveryVehicleRepositoryInterface;
use App\Modules\BaseModules\v1\DeliveryVehicle\Models\DeliveryVehicle;
use App\Support\Crud\BaseRepository;

class DeliveryVehicleRepository extends BaseRepository implements DeliveryVehicleRepositoryInterface
{
    protected string $model = DeliveryVehicle::class;

    protected array $with = [
        'transporter',
    ];
}
