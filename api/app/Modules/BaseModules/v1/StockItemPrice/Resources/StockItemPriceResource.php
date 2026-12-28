<?php

namespace App\Modules\BaseModules\v1\StockItemPrice\Resources;

use App\Http\Resources\SuccessResource;
use Illuminate\Http\Request;

class StockItemPriceResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'stockItemId' => $this->stock_item_id,
            'pricingMethod' => $this->pricing_method,
            'price' => $this->price,
            'markupPercent' => $this->markup_percent,
            'discountPercent' => $this->discount_percent,
            'currency' => $this->currency,
            'customerId' => $this->customer_id,
            'customerGroupId' => $this->customer_group_id,
            'regionId' => $this->region_id,
            'channel' => $this->channel,
            'effectiveFrom' => $this->effective_from?->format('Y-m-d'),
            'effectiveTo' => $this->effective_to?->format('Y-m-d'),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
