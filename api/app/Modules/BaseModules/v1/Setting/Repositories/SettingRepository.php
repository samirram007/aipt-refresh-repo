<?php

namespace App\Modules\BaseModules\v1\Setting\Repositories;

use App\Modules\BaseModules\v1\Setting\Contracts\SettingRepositoryInterface;
use App\Modules\BaseModules\v1\Setting\Models\Setting;
use App\Support\Crud\BaseRepository;

class SettingRepository extends BaseRepository implements SettingRepositoryInterface
{
    protected string $model = Setting::class;

    protected array $with = [];
}
