<?php

namespace App\Modules\TransactionModules\v1\VoucherReference\Repositories;

use App\Modules\TransactionModules\v1\VoucherReference\Contracts\VoucherReferenceRepositoryInterface;
use App\Modules\TransactionModules\v1\VoucherReference\Models\VoucherReference;
use App\Support\Crud\BaseRepository;

class VoucherReferenceRepository extends BaseRepository implements VoucherReferenceRepositoryInterface
{
    protected string $model = VoucherReference::class;

    protected array $with = [
        'voucher',
        'reference_voucher',
    ];
}
