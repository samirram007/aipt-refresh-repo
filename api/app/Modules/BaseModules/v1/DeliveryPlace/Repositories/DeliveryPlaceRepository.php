<?php

namespace App\Modules\BaseModules\v1\DeliveryPlace\Repositories;

use App\Modules\BaseModules\v1\DeliveryPlace\Contracts\DeliveryPlaceRepositoryInterface;
use App\Modules\BaseModules\v1\DeliveryPlace\Models\DeliveryPlace;
use App\Support\Crud\BaseRepository;

class DeliveryPlaceRepository extends BaseRepository implements DeliveryPlaceRepositoryInterface
{
    protected string $model = DeliveryPlace::class;

    protected array $with = [];
}
