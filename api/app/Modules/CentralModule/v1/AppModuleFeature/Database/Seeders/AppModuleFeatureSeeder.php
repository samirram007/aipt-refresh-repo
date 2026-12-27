<?php

namespace App\Modules\CentralModule\v1\AppModuleFeature\Database\Seeders;

use App\Modules\CentralModule\v1\AppModuleFeature\Models\AppModuleFeature;
use Illuminate\Database\Seeder;

class AppModuleFeatureSeeder extends Seeder
{
    public function run(): void
    {
        AppModuleFeature::create(['name' => 'Sample AppModuleFeature']);

        // Uncomment to use factory if available
        // AppModuleFeature::factory()->count(10)->create();
    }
}
