<?php

namespace App\Modules\TenantTransactional\v1\AccountingPeriod\Database\Seeders;

use App\Modules\TenantTransactional\v1\AccountingPeriod\Models\AccountingPeriod;
use Illuminate\Database\Seeder;

class AccountingPeriodSeeder extends Seeder
{
    public function run(): void
    {
        AccountingPeriod::create(['name' => 'Sample AccountingPeriod']);

        // Uncomment to use factory if available
        // AccountingPeriod::factory()->count(10)->create();
    }
}
