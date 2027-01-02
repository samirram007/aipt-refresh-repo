<?php

namespace App\Modules\BaseModules\v1\DocumentUser\Resources;

use App\Http\Resources\SuccessCollection;

class DocumentUserCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            DocumentUserResource::collection($resource),
            $message ?? 'DocumentUser records fetched successfully'
        );
    }
}
