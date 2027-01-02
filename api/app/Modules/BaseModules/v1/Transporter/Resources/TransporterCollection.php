<?php

namespace App\Modules\BaseModules\v1\Transporter\Resources;

use App\Http\Resources\SuccessCollection;

class TransporterCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            TransporterResource::collection($resource),
            $message ?? 'Transporter records fetched successfully'
        );
    }
}
