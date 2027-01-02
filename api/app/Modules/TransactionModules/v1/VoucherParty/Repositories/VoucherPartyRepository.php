<?php

namespace App\Modules\TransactionModules\v1\VoucherParty\Repositories;

use App\Modules\TransactionModules\v1\VoucherParty\Contracts\VoucherPartyRepositoryInterface;
use App\Modules\TransactionModules\v1\VoucherParty\Models\VoucherParty;
use App\Support\Crud\BaseRepository;

class VoucherPartyRepository extends BaseRepository implements VoucherPartyRepositoryInterface
{
    protected string $model = VoucherParty::class;

    protected array $with = [];
}
