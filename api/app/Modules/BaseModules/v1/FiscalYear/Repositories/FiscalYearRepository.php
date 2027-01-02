<?php

namespace App\Modules\BaseModules\v1\FiscalYear\Repositories;

use App\Modules\BaseModules\v1\FiscalYear\Contracts\FiscalYearRepositoryInterface;
use App\Modules\BaseModules\v1\FiscalYear\Models\FiscalYear;
use App\Support\Crud\BaseRepository;

class FiscalYearRepository extends BaseRepository implements FiscalYearRepositoryInterface
{
    protected string $model = FiscalYear::class;

    protected array $with = [
        'company',
    ];
}
