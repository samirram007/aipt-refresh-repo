<?php

namespace App\Modules\BaseModules\v1\DocumentUser\Resources;

use App\Http\Resources\SuccessCollection;

class DocumentUserCollection extends SuccessCollection
{
    public function toArray($request): array
    {
        return DocumentUserResource::collection($this->collection);
    }
}
