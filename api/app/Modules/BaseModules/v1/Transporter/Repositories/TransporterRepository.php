<?php

namespace App\Modules\BaseModules\v1\Transporter\Repositories;

use App\Modules\BaseModules\v1\Transporter\Contracts\TransporterRepositoryInterface;
use App\Modules\BaseModules\v1\Transporter\Models\Transporter;
use App\Support\Crud\BaseRepository;

class TransporterRepository extends BaseRepository implements TransporterRepositoryInterface
{
    protected string $model = Transporter::class;

    protected array $with = [
        'account_ledger',
        'address',
    ];
}
