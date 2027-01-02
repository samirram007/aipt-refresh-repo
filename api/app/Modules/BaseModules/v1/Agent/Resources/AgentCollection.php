<?php

namespace App\Modules\BaseModules\v1\Agent\Resources;

use App\Http\Resources\SuccessCollection;

class AgentCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            AgentResource::collection($resource),
            $message ?? 'Agent records fetched successfully'
        );
    }
}
