<?php

namespace App\Modules\TenantModules\v1\StockCategory\Resources;

use App\Http\Resources\SuccessResource;
use Illuminate\Http\Request;

class StockCategoryResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'status' => $this->status,
            'description' => $this->description,
            'parentId' => $this->parent_id,
            'parent' => new StockCategoryResource($this->whenLoaded('parent')),

        ];
    }
}
