<?php

namespace App\Modules\CentralModule\v1\HsnSacCode\Resources;

use App\Http\Resources\SuccessResource;
use Illuminate\Http\Request;

class HsnSacCodeResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'description' => $this->description,
            'status' => $this->status,
            'type' => $this->type,
            'gstSlabId' => $this->gst_slab_id,
            'gstCategoryId' => $this->gst_category_id,
            'gstType' => $this->gst_type,
            'isGstInclusive' => (bool) $this->is_gst_inclusive,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
