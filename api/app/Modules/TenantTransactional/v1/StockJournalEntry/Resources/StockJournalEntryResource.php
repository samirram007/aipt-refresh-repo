<?php

namespace App\Modules\TenantTransactional\v1\StockJournalEntry\Resources;

use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\StockItem\Resources\StockItemResource;
use App\Modules\TenantModules\v1\StorageUnit\Resources\StorageUnitResource;
use App\Modules\TenantTransactional\v1\StockJournal\Resources\StockJournalResource;
use App\Modules\TenantTransactional\v1\StockJournalStorageUnitEntry\Resources\StockJournalStorageUnitEntryResource;
use Illuminate\Http\Request;

class StockJournalEntryResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'stockJournalId' => $this->stock_journal_id,
            'stockItemId' => $this->stock_item_id,
            'stockUnitId' => $this->storage_unit_id,
            'alternateUnitId' => $this->alternate_unit_id,
            'unitRatio' => $this->unit_ratio,
            'itemCost' => $this->item_cost,
            'actualQuantity' => $this->actual_quantity,
            'billingQuantity' => $this->billing_quantity,
            'rate' => $this->rate,
            'rateUnitId' => $this->rate_unit_id,
            'rateUnitRatio' => $this->rate_unit_ratio,
            'discountPercentage' => $this->discount_percentage,
            'discount' => $this->discount,
            'amount' => $this->amount,
            'movementType' => $this->movement_type,
            'rateUnit' => StorageUnitResource::make($this->whenLoaded('rate_unit')),
            'createdAt' => $this->created_at?->toISOString(),
            'updatedAt' => $this->updated_at?->toISOString(),
            'stockJournalStorageUnitEntries' => StockJournalStorageUnitEntryResource::collection($this->whenLoaded('stock_journal_storage_unit_entries')),
            'stockJournal' => StockJournalResource::make($this->whenLoaded('stock_journal')),
            'stockItem' => StockItemResource::make($this->whenLoaded('stock_item')),
            'stockUnit' => StorageUnitResource::make($this->whenLoaded('storage_unit')),
            'alternateUnit' => StorageUnitResource::make($this->whenLoaded('alternate_unit')),
            'stockInHand' => $this->stock_in_hand,

        ];
    }
}
