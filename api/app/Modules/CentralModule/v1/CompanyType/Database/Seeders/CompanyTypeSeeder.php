<?php

namespace App\Modules\CentralModule\v1\CompanyType\Database\Seeders;

use App\Modules\CentralModule\v1\CompanyType\Models\CompanyType;
use Illuminate\Database\Seeder;

class CompanyTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Transport', 'code' => 'TRAN', 'description' => 'Transport industry', 'status' => 'active'],
            ['name' => 'Manufacturing', 'code' => 'MFG', 'description' => 'Manufacturing industry', 'status' => 'active'],
            ['name' => 'Trading', 'code' => 'TRD', 'description' => 'Trading and distribution', 'status' => 'active'],
            ['name' => 'Services', 'code' => 'SVC', 'description' => 'Service-based business', 'status' => 'active'],
            ['name' => 'Retail', 'code' => 'RTL', 'description' => 'Retail business', 'status' => 'active'],
            ['name' => 'Wholesale', 'code' => 'WHL', 'description' => 'Wholesale business', 'status' => 'active'],
            ['name' => 'Construction', 'code' => 'CNS', 'description' => 'Construction and real estate', 'status' => 'active'],
            ['name' => 'Agriculture', 'code' => 'AGR', 'description' => 'Agriculture and farming', 'status' => 'active'],
            ['name' => 'Healthcare', 'code' => 'HLT', 'description' => 'Healthcare and pharma', 'status' => 'active'],
            ['name' => 'Education', 'code' => 'EDU', 'description' => 'Education and training', 'status' => 'active'],
            ['name' => 'Technology', 'code' => 'TEC', 'description' => 'Technology and IT services', 'status' => 'active'],
            ['name' => 'Logistics', 'code' => 'LOG', 'description' => 'Logistics and supply chain', 'status' => 'active'],
        ];

        foreach ($types as $type) {
            CompanyType::updateOrCreate(['code' => $type['code']], $type);
        }
    }
}
