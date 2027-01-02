<?php

namespace App\Modules\TransactionModules\v1\VoucherPaymentMode\Repositories;

use App\Modules\TransactionModules\v1\VoucherPaymentMode\Contracts\VoucherPaymentModeRepositoryInterface;
use App\Modules\TransactionModules\v1\VoucherPaymentMode\Models\VoucherPaymentMode;
use App\Support\Crud\BaseRepository;

class VoucherPaymentModeRepository extends BaseRepository implements VoucherPaymentModeRepositoryInterface
{
    protected string $model = VoucherPaymentMode::class;

    protected array $with = [];
}
