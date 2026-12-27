<?php

namespace App\Modules\TenantModules\v1\Transporter\Database\Seeders;

use App\Modules\TenantModules\v1\Transporter\Models\Transporter;
use Illuminate\Database\Seeder;

class TransporterSeeder extends Seeder
{
    public function run(): void
    {
        Transporter::create(['name' => 'Sample Transporter']);

        // Uncomment to use factory if available
        // Transporter::factory()->count(10)->create();
    }
}
