<?php

namespace App\Modules\BaseModules\v1\Grade\Repositories;

use App\Modules\BaseModules\v1\Grade\Contracts\GradeRepositoryInterface;
use App\Modules\BaseModules\v1\Grade\Models\Grade;
use App\Support\Crud\BaseRepository;

class GradeRepository extends BaseRepository implements GradeRepositoryInterface
{
    protected string $model = Grade::class;

    protected array $with = [];
}
