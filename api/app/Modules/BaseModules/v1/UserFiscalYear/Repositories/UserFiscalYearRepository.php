<?php

namespace App\Modules\BaseModules\v1\UserFiscalYear\Repositories;

use App\Modules\BaseModules\v1\UserFiscalYear\Contracts\UserFiscalYearRepositoryInterface;
use App\Modules\BaseModules\v1\UserFiscalYear\Models\UserFiscalYear;
use App\Support\Crud\BaseRepository;

class UserFiscalYearRepository extends BaseRepository implements UserFiscalYearRepositoryInterface
{
    protected string $model = UserFiscalYear::class;

    protected array $with = [
        'user',
        'fiscal_year.company',
    ];
}
