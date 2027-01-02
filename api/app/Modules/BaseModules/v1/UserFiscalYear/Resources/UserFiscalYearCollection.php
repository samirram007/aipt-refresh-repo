<?php

namespace App\Modules\BaseModules\v1\UserFiscalYear\Resources;

use App\Http\Resources\SuccessCollection;

class UserFiscalYearCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            UserFiscalYearResource::collection($resource),
            $message ?? 'UserFiscalYear records fetched successfully'
        );
    }
}
