<?php

namespace App\Modules\CentralModule\v1\Tenant\Resources;

use App\Http\Resources\SuccessCollection;
use Illuminate\Http\Request;

class TenantDomainCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            TenantDomainResource::collection($resource),
            $message ?? 'Domains fetched successfully',
        );
    }

    /**
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return parent::toArray($request);
    }
}
