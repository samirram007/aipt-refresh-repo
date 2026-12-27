<?php

namespace App\Modules\TenantModules\v1\EmployeeGroup\Resources;

use App\Http\Resources\SuccessResource;
use Illuminate\Http\Request;

class EmployeeGroupResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
        ];
    }
}
