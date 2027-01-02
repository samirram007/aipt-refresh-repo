<?php

namespace App\Modules\BaseModules\v1\AccountLedger\Contracts;

use App\Support\Crud\Contracts\CrudRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

interface AccountLedgerRepositoryInterface extends CrudRepositoryInterface
{
    public function getByGroupCodes(array $codes, array $with = []): Collection;
}
