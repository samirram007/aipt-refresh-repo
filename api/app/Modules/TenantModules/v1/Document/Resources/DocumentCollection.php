<?php

namespace App\Modules\TenantModules\v1\Document\Resources;

use App\Http\Resources\SuccessCollection;

class DocumentCollection extends SuccessCollection
{
    public function toArray($request): array
    {
        return DocumentResource::collection($this->collection);
    }
}
