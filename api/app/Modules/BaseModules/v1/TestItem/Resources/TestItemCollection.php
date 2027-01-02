<?php

namespace App\Modules\BaseModules\v1\TestItem\Resources;

use App\Http\Resources\SuccessCollection;

class TestItemCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            TestItemResource::collection($resource),
            $message ?? 'TestItem records fetched successfully'
        );
    }
}
