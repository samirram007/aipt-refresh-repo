<?php

namespace App\Modules\TransactionModules\v1\VoucherNo\Repositories;

use App\Modules\TransactionModules\v1\VoucherNo\Contracts\VoucherNoRepositoryInterface;
use App\Modules\TransactionModules\v1\VoucherNo\Models\VoucherNo;
use App\Support\Crud\BaseRepository;

class VoucherNoRepository extends BaseRepository implements VoucherNoRepositoryInterface
{
    protected string $model = VoucherNo::class;

    protected array $with = [];
}
