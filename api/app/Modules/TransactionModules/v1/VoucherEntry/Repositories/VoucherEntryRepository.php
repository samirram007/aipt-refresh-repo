<?php

namespace App\Modules\TransactionModules\v1\VoucherEntry\Repositories;

use App\Modules\TransactionModules\v1\VoucherEntry\Contracts\VoucherEntryRepositoryInterface;
use App\Modules\TransactionModules\v1\VoucherEntry\Models\VoucherEntry;
use App\Support\Crud\BaseRepository;

class VoucherEntryRepository extends BaseRepository implements VoucherEntryRepositoryInterface
{
    protected string $model = VoucherEntry::class;

    protected array $with = [
        'account_ledger',
        'voucher',
    ];
}
