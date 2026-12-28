<?php

namespace App\Modules\BaseModules\v1\StockItemBatch\Resources;

use App\Http\Resources\SuccessResource;
use Illuminate\Http\Request;

class StockItemBatchResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'stockItemId' => $this->stock_item_id,
            'batchNo' => $this->batch_no,
            'quantity' => $this->quantity,
            'storageUnitId' => $this->storage_unit_id,
            'manufactureDate' => $this->manufacture_date?->format('Y-m-d'),
            'expiryDate' => $this->expiry_date?->format('Y-m-d'),
            'status' => $this->status,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
