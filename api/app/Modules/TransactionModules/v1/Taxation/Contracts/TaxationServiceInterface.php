<?php

namespace App\Modules\TransactionModules\v1\Taxation\Contracts;

use App\Modules\TransactionModules\v1\Voucher\Models\Voucher;
use App\Support\AuditContext;

interface TaxationServiceInterface
{
    public function calculate(array $input): array;

    public function applyToVoucher(Voucher $voucher, array $data, AuditContext $ctx): array;
}
