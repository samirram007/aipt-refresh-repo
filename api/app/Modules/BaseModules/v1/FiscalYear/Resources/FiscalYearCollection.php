<?php

namespace App\Modules\BaseModules\v1\FiscalYear\Resources;

use App\Http\Resources\SuccessCollection;

class FiscalYearCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            FiscalYearResource::collection($resource),
            $message ?? 'FiscalYear records fetched successfully'
        );
    }
}
