<?php

namespace App\Modules\TenantModules\v1\LeaveType\Database\Seeders;

use App\Modules\TenantModules\v1\LeaveType\Models\LeaveType;
use Illuminate\Database\Seeder;

class LeaveTypeSeeder extends Seeder
{
    public function run(): void
    {
        LeaveType::create(['name' => 'Sample LeaveType']);

        // Uncomment to use factory if available
        // LeaveType::factory()->count(10)->create();
    }
}
