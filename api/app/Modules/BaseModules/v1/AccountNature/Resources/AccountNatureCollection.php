<?php

namespace App\Modules\BaseModules\v1\AccountNature\Resources;

use App\Http\Resources\SuccessCollection;

class AccountNatureCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            AccountNatureResource::collection($resource),
            $message ?? 'AccountNature records fetched successfully'
        );
    }
}
