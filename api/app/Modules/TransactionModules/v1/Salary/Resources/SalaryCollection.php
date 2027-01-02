<?php

namespace App\Modules\TransactionModules\v1\Salary\Resources;

use App\Http\Resources\SuccessCollection;

class SalaryCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            SalaryResource::collection($resource),
            $message ?? 'Salary records fetched successfully'
        );
    }
}
