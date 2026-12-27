<?php

namespace App\Modules\TenantModules\v1\UserFiscalYear\Database\Seeders;

use App\Modules\TenantModules\v1\UserFiscalYear\Models\UserFiscalYear;
use Illuminate\Database\Seeder;

class UserFiscalYearSeeder extends Seeder
{
    public function run(): void
    {
        UserFiscalYear::create(['user_id' => 1, 'fiscal_year_id' => 1]);

        // Uncomment to use factory if available
        // UserFiscalYear::factory()->count(10)->create();
    }
}
