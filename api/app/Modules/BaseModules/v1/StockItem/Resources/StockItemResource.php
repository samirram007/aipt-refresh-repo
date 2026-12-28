<?php

namespace App\Modules\BaseModules\v1\StockItem\Resources;

use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\StorageUnit\Resources\StorageUnitResource;
use Illuminate\Http\Request;

class StockItemResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'printName' => $this->print_name,
            'sku' => $this->sku,
            'articleNo' => $this->article_no,
            'partNo' => $this->part_no,
            'description' => $this->description,
            'stockCategoryId' => $this->stock_category_id,
            'stockGroupId' => $this->stock_group_id,
            'stockUnitId' => $this->storage_unit_id,
            'alternateStorageUnitId' => $this->alternate_storage_unit_id,
            'baseUnitValue' => $this->base_unit_value,
            'alternateUnitValue' => $this->alternate_unit_value,
            'uniqueQuantityId' => $this->unique_quantity_id,
            'typeOfSupply' => $this->type_of_supply,
            'isNegativeSalesAllow' => $this->is_negative_sales_allow,
            'isMaintainBatch' => $this->is_maintain_batch,
            'isMaintainSerial' => $this->is_maintain_serial,
            'useExpiryDate' => $this->use_expiry_date,
            'trackManufacturingDate' => $this->track_manufacturing_date,

            'uniqueQuantityCodeId' => $this->unique_quantity_code_id,

            'isFinishGoods' => $this->is_finish_goods,
            'isRawMaterial' => $this->is_raw_material,
            'isUnfinishedGoods' => $this->is_unfinished_goods,
            'costingMethod' => $this->costing_method,
            'marketValuationMethod' => $this->market_valuation_method,
            'reorderLevel' => $this->reorder_level,
            'minimumStock' => $this->minimum_stock,
            'maximumStock' => $this->maximum_stock,
            'hasBom' => $this->has_bom,
            'isSalesAsNewManufacture' => $this->is_sales_as_new_manufacture,
            'isPurchaseAsConsumed' => $this->is_purchase_as_consumed,
            'isRejectionAsScrap' => $this->is_rejection_as_scrap,
            'isGstApplicable' => $this->is_gst_applicable,
            'rateOfDuty' => $this->rate_of_duty,
            'hsnSacCode' => $this->hsn_sac_code,
            'isGstInclusive' => $this->is_gst_inclusive,
            'gstType' => $this->gst_type,
            'brandId' => $this->stock_item_brand_id,
            'mrp' => $this->mrp,
            'standardCost' => $this->standard_cost,
            'standardSellingPrice' => $this->standard_selling_price,
            'icon' => $this->icon,
            'status' => $this->status,
            'createdAt' => $this->created_at,
            'updatedAt' => $this->updated_at,
            'stockInHand' => $this->stock_in_hand,

            'stockUnit' => StorageUnitResource::make($this->whenLoaded('storage_unit')),
            'alternateStorageUnit' => StorageUnitResource::make($this->whenLoaded('alternate_storage_unit')),

        ];
    }
}
