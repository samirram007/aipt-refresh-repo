<?php

namespace App\Modules\CentralModule\v1\UniqueQuantityCode\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UniqueQuantityCodeSeeder extends Seeder
{
    public function run(): void
    {
        DB::connection('central')->table('unique_quantity_codes')->delete();
        $uqcs = [
            ['name' => 'BAGS', 'code' => 'BAG', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaBoxOpen', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'BALE', 'code' => 'BAL', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaBoxes', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'BUNDLES', 'code' => 'BDL', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaBoxes', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'BUCKLES', 'code' => 'BKL', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaLink', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'BILLIONS OF UNITS', 'code' => 'BOU', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaInfinity', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'BOX', 'code' => 'BOX', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaBox', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'BOTTLES', 'code' => 'BTL', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaWineBottle', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'BUNCHES', 'code' => 'BUN', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaSeedling', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'CANS', 'code' => 'CAN', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaRecycle', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'CUBIC METER', 'code' => 'CBM', 'quantity_type' => 'volume', 'description' => null, 'status' => 'active', 'icon' => 'FaCube', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'CUBIC CENTIMETER', 'code' => 'CCM', 'quantity_type' => 'volume', 'description' => null, 'status' => 'active', 'icon' => 'FaCube', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'CENTIMETER', 'code' => 'CMS', 'quantity_type' => 'length', 'description' => null, 'status' => 'active', 'icon' => 'FaRuler', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'CARTONS', 'code' => 'CTN', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaBoxes', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'DOZEN', 'code' => 'DOZ', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaBox', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'DRUM', 'code' => 'DRM', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaDrum', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'GREAT GROSS', 'code' => 'GGR', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaCube', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'GRAMS', 'code' => 'GMS', 'quantity_type' => 'weight', 'description' => null, 'status' => 'active', 'icon' => 'FaWeight', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'GROSS', 'code' => 'GRS', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaCube', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'GROSS YARDS', 'code' => 'GYD', 'quantity_type' => 'length', 'description' => null, 'status' => 'active', 'icon' => 'FaRuler', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'KILOGRAMS', 'code' => 'KGS', 'quantity_type' => 'weight', 'description' => null, 'status' => 'active', 'icon' => 'FaWeightHanging', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'KILOLITER', 'code' => 'KLR', 'quantity_type' => 'volume', 'description' => null, 'status' => 'active', 'icon' => 'FaTint', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'KILOMETRE', 'code' => 'KME', 'quantity_type' => 'length', 'description' => null, 'status' => 'active', 'icon' => 'FaRuler', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'MILLILITRE', 'code' => 'MLT', 'quantity_type' => 'volume', 'description' => null, 'status' => 'active', 'icon' => 'FaTint', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'METERS', 'code' => 'MTR', 'quantity_type' => 'length', 'description' => null, 'status' => 'active', 'icon' => 'FaRuler', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'METRIC TONS', 'code' => 'MTS', 'quantity_type' => 'weight', 'description' => null, 'status' => 'active', 'icon' => 'FaWeightHanging', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'NUMBERS', 'code' => 'NOS', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaHashtag', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'PACKS', 'code' => 'PAC', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaBoxes', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'PIECES', 'code' => 'PCS', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaCube', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'PAIRS', 'code' => 'PRS', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaLink', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'QUINTAL', 'code' => 'QTL', 'quantity_type' => 'weight', 'description' => null, 'status' => 'active', 'icon' => 'FaWeight', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'ROLLS', 'code' => 'ROL', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaBoxes', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'SETS', 'code' => 'SET', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaThLarge', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'SQUARE FEET', 'code' => 'SQF', 'quantity_type' => 'area', 'description' => null, 'status' => 'active', 'icon' => 'FaShapes', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'SQUARE METERS', 'code' => 'SQM', 'quantity_type' => 'area', 'description' => null, 'status' => 'active', 'icon' => 'FaShapes', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'SQUARE YARDS', 'code' => 'SQY', 'quantity_type' => 'area', 'description' => null, 'status' => 'active', 'icon' => 'FaShapes', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'TABLETS', 'code' => 'TBS', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaTabletAlt', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'TEN GROSS', 'code' => 'TGM', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaBox', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'THOUSANDS', 'code' => 'THD', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaHashtag', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'TONNES', 'code' => 'TON', 'quantity_type' => 'weight', 'description' => null, 'status' => 'active', 'icon' => 'FaWeightHanging', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'TUBES', 'code' => 'TUB', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaCircle', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'US GALLONS', 'code' => 'UGS', 'quantity_type' => 'volume', 'description' => null, 'status' => 'active', 'icon' => 'FaTint', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'UNITS', 'code' => 'UNT', 'quantity_type' => 'measure', 'description' => null, 'status' => 'active', 'icon' => 'FaHashtag', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'YARDS', 'code' => 'YDS', 'quantity_type' => 'length', 'description' => null, 'status' => 'active', 'icon' => 'FaRuler', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'OTHERS', 'code' => 'OTH', 'quantity_type' => 'others', 'description' => null, 'status' => 'active', 'icon' => 'FaEllipsisH', 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach ($uqcs as $uqc) {
            $uqc['id'] = (string) Str::uuid();
            DB::connection('central')->table('unique_quantity_codes')->insert($uqc);
        }
    }
}
