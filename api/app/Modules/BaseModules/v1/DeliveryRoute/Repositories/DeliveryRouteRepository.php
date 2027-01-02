<?php

namespace App\Modules\BaseModules\v1\DeliveryRoute\Repositories;

use App\Modules\BaseModules\v1\DeliveryRoute\Contracts\DeliveryRouteRepositoryInterface;
use App\Modules\BaseModules\v1\DeliveryRoute\Models\DeliveryRoute;
use App\Support\Crud\BaseRepository;

class DeliveryRouteRepository extends BaseRepository implements DeliveryRouteRepositoryInterface
{
    protected string $model = DeliveryRoute::class;

    protected array $with = [
        'source_place',
        'destination_place',
        'transporter',
        'rate_unit',
    ];
}
