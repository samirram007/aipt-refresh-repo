<?php

namespace App\Modules\BaseModules\v1\Document\Resources;

use App\Http\Resources\SuccessCollection;

class DocumentCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            DocumentResource::collection($resource),
            $message ?? 'Document records fetched successfully'
        );
    }
}
