<?php

namespace App\Modules\CentralModule\v1\HsnSacCode\Database\Seeders;

use App\Modules\CentralModule\v1\HsnSacCode\Models\HsnSacCode;
use Illuminate\Database\Seeder;

class HsnSacCodeSeeder extends Seeder
{
    public function run(): void
    {
        $codes = [
            ['code' => '1001', 'description' => 'Wheat and meslin', 'type' => 'hsn', 'status' => 'active'],
            ['code' => '1006', 'description' => 'Rice', 'type' => 'hsn', 'status' => 'active'],
            ['code' => '1701', 'description' => 'Cane or beet sugar', 'type' => 'hsn', 'status' => 'active'],
            ['code' => '2201', 'description' => 'Waters, including natural or artificial mineral waters', 'type' => 'hsn', 'status' => 'active'],
            ['code' => '3004', 'description' => 'Medicaments for therapeutic or prophylactic uses', 'type' => 'hsn', 'status' => 'active'],
            ['code' => '4901', 'description' => 'Printed books, brochures and similar printed matter', 'type' => 'hsn', 'status' => 'active'],
            ['code' => '6109', 'description' => 'T-shirts, singlets and other vests, knitted or crocheted', 'type' => 'hsn', 'status' => 'active'],
            ['code' => '6403', 'description' => 'Footwear with outer soles of rubber, plastics, leather', 'type' => 'hsn', 'status' => 'active'],
            ['code' => '8471', 'description' => 'Automatic data processing machines and units thereof', 'type' => 'hsn', 'status' => 'active'],
            ['code' => '8517', 'description' => 'Telephone sets, including smartphones', 'type' => 'hsn', 'status' => 'active'],
            ['code' => '9403', 'description' => 'Other furniture and parts thereof', 'type' => 'hsn', 'status' => 'active'],
            ['code' => '9983', 'description' => 'Other professional, technical and business services', 'type' => 'sac', 'status' => 'active'],
        ];

        foreach ($codes as $code) {
            HsnSacCode::updateOrCreate(['code' => $code['code']], $code);
        }
    }
}
