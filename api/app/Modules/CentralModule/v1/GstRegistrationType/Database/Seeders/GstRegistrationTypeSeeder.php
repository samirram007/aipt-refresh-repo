<?php

namespace App\Modules\CentralModule\v1\GstRegistrationType\Database\Seeders;

use App\Modules\CentralModule\v1\GstRegistrationType\Models\GstRegistrationType;
use Illuminate\Database\Seeder;

class GstRegistrationTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Unknown', 'status' => 'active'],
            ['name' => 'Composition', 'status' => 'active'],
            ['name' => 'Regular', 'status' => 'active'],
            ['name' => 'Unregistered/Consumer', 'status' => 'active'],
            ['name' => 'Government entity / TDS', 'status' => 'inactive'],
            ['name' => 'Regular - SEZ', 'status' => 'inactive'],
            ['name' => 'Regular - Deemed Exporter', 'status' => 'inactive'],
            ['name' => 'Regular - Exports (EOU)', 'status' => 'inactive'],
            ['name' => 'e-Commerce Operator', 'status' => 'inactive'],
            ['name' => 'Input Service Distributor', 'status' => 'inactive'],
            ['name' => 'Embassy/UN Body', 'status' => 'inactive'],
            ['name' => 'Non-Resident Taxpayer', 'status' => 'inactive'],
        ];

        foreach ($types as $type) {
            GstRegistrationType::updateOrCreate(
                ['name' => $type['name']],
                $type
            );
        }
    }
}
