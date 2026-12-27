<?php

namespace App\Modules\CentralModule\v1\CompanyType\Resources;

use App\Http\Resources\SuccessCollection;
use Illuminate\Http\Request;

class CompanyTypeCollection extends SuccessCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return parent::toArray($request);
    }
}
