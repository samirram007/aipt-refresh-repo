<?php

namespace App\Modules\BaseModules\v1\AccountGroup\Contracts;

use App\Support\Crud\Contracts\CrudRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

interface AccountGroupRepositoryInterface extends CrudRepositoryInterface
{
    public function getCurrentLiabilityGroups(): Collection;
}
