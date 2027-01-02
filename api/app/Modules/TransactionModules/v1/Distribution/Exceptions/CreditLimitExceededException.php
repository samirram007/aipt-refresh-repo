<?php

namespace App\Modules\TransactionModules\v1\Distribution\Exceptions;

use RuntimeException;

class CreditLimitExceededException extends RuntimeException
{
    public function __construct(public array $context, string $message = 'CREDIT_LIMIT_EXCEEDED')
    {
        parent::__construct($message);
    }
}
