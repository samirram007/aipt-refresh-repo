<?php

namespace App\Modules\BaseModules\v1\StockItem\Database\Seeders;

use App\Modules\BaseModules\v1\StockCategory\Models\StockCategory;
use App\Modules\BaseModules\v1\StockGroup\Models\StockGroup;
use App\Modules\BaseModules\v1\StockItem\Models\StockItem;
use App\Modules\BaseModules\v1\StockItemBrand\Models\StockItemBrand;
use App\Modules\BaseModules\v1\StorageUnit\Models\StorageUnit;
use App\Modules\CentralModule\v1\UniqueQuantityCode\Models\UniqueQuantityCode;
use Illuminate\Database\Seeder;

class StockItemSeeder extends Seeder
{
    public function run(): void
    {
        StockItem::query()->delete();
        // Assuming related models (StorageUnit, Uqc, Brand, StockCategory, StockGroup) are seeded or exist
        $storageUnit = StorageUnit::where('name', 'Main Godown')->first() ?? StorageUnit::create([
            'name' => 'Main Godown',
            'code' => 'MAIN',
            'description' => 'Default main godown',
            'status' => 'active',
            'icon' => 'FaWarehouse',
            'storage_unit_type' => 'FACILITY',
            'storage_unit_category' => 'PHYSICAL',
        ]);
        $uqc = UniqueQuantityCode::where('code', 'KGS')->first() ??
            UniqueQuantityCode::create(['code' => 'KGS', 'name' => 'Kilogram', 'description' => 'Kilogram', 'status' => 'active']);
        $brand = StockItemBrand::where('name', 'UltraTech')->first() ??
            StockItemBrand::create([
                'name' => 'UltraTech',
                'code' => 'UT',
                'description' => 'A leading brand of cement and construction materials by UltraTech Cement Limited',
                'status' => 'active',
                'icon' => 'FaCubes',
            ]);
        $stockCategory = StockCategory::where('name', 'Cement')->first() ?? StockCategory::create(['name' => 'Cement']);
        $stockGroup = StockGroup::where('name', 'Building Materials')->first() ?? StockGroup::create(['name' => 'Building Materials']);

        StockItem::create([
            'name' => 'UltraTech PPC HDPE / PP PACK',
            'code' => 'FPPUTHP1240000',
            'print_name' => 'UltraTech Portland Pozzolana Cement',
            'sku' => 'UTPPC001',
            'article_no' => null,
            'part_no' => null,
            'description' => 'Portland Pozzolana Cement (PPC) in HDPE/PP Pack',
            'storage_unit_id' => $storageUnit->id,
            'alternate_storage_unit_id' => $storageUnit->id,
            'base_unit_value' => 1.0, // 1 MT
            'alternate_unit_value' => 20.0, // 20 Bags per MT (assuming 50 KG per bag)
            'unique_quantity_code_id' => $uqc->id,
            'type_of_supply' => 'goods',
            'is_negative_sales_allow' => false,
            'is_maintain_batch' => true,
            'is_maintain_serial' => false,
            'use_expiry_date' => false,
            'track_manufacturing_date' => false,
            'has_bom' => false,
            'is_finish_goods' => true,
            'is_raw_material' => false,
            'is_unfinished_goods' => false,
            'costing_method' => 'avg_cost',
            'market_valuation_method' => 'avg_price',
            'reorder_level' => 10.0,
            'minimum_stock' => 5.0,
            'maximum_stock' => 50.0,
            'is_sales_as_new_manufacture' => false,
            'is_purchase_as_consumed' => false,
            'is_rejection_as_scrap' => false,
            'is_gst_applicable' => true,
            'rate_of_duty' => 0.0, // No tax as per document
            'hsn_sac_code' => '25232930',
            'is_gst_inclusive' => false,
            'gst_type' => 'cgst_sgst',
            'stock_item_brand_id' => $brand->id,
            'stock_category_id' => $stockCategory->id,
            'stock_group_id' => $stockGroup->id,
            'mrp' => 550.00, // Estimated MRP per MT
            'standard_cost' => 5083.05, // As per document rate per MT
            'standard_selling_price' => 5083.05, // As per document rate per MT
            'icon' => null,
            'status' => 'active',
        ]);
        StockItem::create(
            [
                'name' => 'PORTLAND COMPOSITE C - LAMINATED PAPER PACK',
                'code' => 'FPCUCLH1240000',
                'print_name' => 'PORTLAND COMPOSITE C - LAMINATED PAPER PACK',
                'sku' => 'UTPPC002',
                'article_no' => null,
                'part_no' => null,
                'description' => 'FPCUTLP1240000 ULTRATECH PCC',
                'storage_unit_id' => $storageUnit->id,
                'alternate_storage_unit_id' => $storageUnit->id,
                'base_unit_value' => 1.0, // 1 MT
                'alternate_unit_value' => 20.0, // 20 Bags per MT (assuming 50 KG per bag)
                'unique_quantity_code_id' => $uqc->id,
                'type_of_supply' => 'goods',
                'is_negative_sales_allow' => false,
                'is_maintain_batch' => true,
                'is_maintain_serial' => false,
                'use_expiry_date' => false,
                'track_manufacturing_date' => false,
                'has_bom' => false,
                'is_finish_goods' => true,
                'is_raw_material' => false,
                'is_unfinished_goods' => false,
                'costing_method' => 'avg_cost',
                'market_valuation_method' => 'avg_price',
                'reorder_level' => 10.0,
                'minimum_stock' => 5.0,
                'maximum_stock' => 50.0,
                'is_sales_as_new_manufacture' => false,
                'is_purchase_as_consumed' => false,
                'is_rejection_as_scrap' => false,
                'is_gst_applicable' => true,
                'rate_of_duty' => 0.0, // No tax as per document
                'hsn_sac_code' => '25232930',
                'is_gst_inclusive' => false,
                'gst_type' => 'cgst_sgst',
                'stock_item_brand_id' => $brand->id,
                'stock_category_id' => $stockCategory->id,
                'stock_group_id' => $stockGroup->id,
                'mrp' => 5478.11, // Estimated MRP per MT
                'standard_cost' => 5478.11, // As per document rate per MT
                'standard_selling_price' => 5478.11, // As per document rate per MT
                'icon' => null,
                'status' => 'active',
            ]
        );

        StockItem::create(
            [
                'name' => 'PORTLAND  COMPOSITE C -ULTRATECH  PREMIUM',
                'code' => 'FPCUTLP1240000',
                'print_name' => 'PORTLAND  COMPOSITE C',
                'sku' => 'UTPPC003',
                'article_no' => null,
                'part_no' => null,
                'description' => 'FPCUTLP1240000 ULTRATECH PREMIUM',
                'storage_unit_id' => $storageUnit->id,
                'alternate_storage_unit_id' => $storageUnit->id,
                'base_unit_value' => 1.0, // 1 MT
                'alternate_unit_value' => 20.0, // 20 Bags per MT (assuming 50 KG per bag)
                'unique_quantity_code_id' => $uqc->id,
                'type_of_supply' => 'goods',
                'is_negative_sales_allow' => false,
                'is_maintain_batch' => true,
                'is_maintain_serial' => false,
                'use_expiry_date' => false,
                'track_manufacturing_date' => false,
                'has_bom' => false,
                'is_finish_goods' => true,
                'is_raw_material' => false,
                'is_unfinished_goods' => false,
                'costing_method' => 'avg_cost',
                'market_valuation_method' => 'avg_price',
                'reorder_level' => 10.0,
                'minimum_stock' => 5.0,
                'maximum_stock' => 50.0,
                'is_sales_as_new_manufacture' => false,
                'is_purchase_as_consumed' => false,
                'is_rejection_as_scrap' => false,
                'is_gst_applicable' => true,
                'rate_of_duty' => 0.0, // No tax as per document
                'hsn_sac_code' => '2523 29 90',
                'is_gst_inclusive' => false,
                'gst_type' => 'cgst_sgst',
                'stock_item_brand_id' => $brand->id,
                'stock_category_id' => $stockCategory->id,
                'stock_group_id' => $stockGroup->id,
                'mrp' => 5623.63, // Estimated MRP per MT
                'standard_cost' => 5623.63, // As per document rate per MT
                'standard_selling_price' => 5623.63, // As per document rate per MT
                'icon' => null,
                'status' => 'active',
            ]
        );
    }
}
