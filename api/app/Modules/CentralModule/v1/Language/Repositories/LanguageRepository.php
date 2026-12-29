<?php

namespace App\Modules\CentralModule\v1\Language\Repositories;

use App\Modules\CentralModule\v1\Language\Models\Language;
use App\Support\Crud\BaseRepository;

class LanguageRepository extends BaseRepository
{
    protected string $model = Language::class;

    protected array $with = [];
}
