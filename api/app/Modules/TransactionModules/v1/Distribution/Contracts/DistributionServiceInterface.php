<?php

namespace App\Modules\TransactionModules\v1\Distribution\Contracts;

interface DistributionServiceInterface
{
    public function calculateLine(array $input): array;
}
