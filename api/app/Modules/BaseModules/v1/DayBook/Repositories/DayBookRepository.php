<?php

namespace App\Modules\BaseModules\v1\DayBook\Repositories;

use App\Modules\BaseModules\v1\DayBook\Contracts\DayBookRepositoryInterface;
use App\Modules\BaseModules\v1\DayBook\Models\DayBook;
use App\Support\Crud\BaseRepository;

class DayBookRepository extends BaseRepository implements DayBookRepositoryInterface
{
    protected string $model = DayBook::class;

    protected array $with = [
        'voucher_entries.account_ledger',
        'voucher_type',
        'company',
    ];
}
