<?php

namespace App\Modules\BaseModules\v1\Employee\Database\Seeders;

use App\Modules\BaseModules\v1\Employee\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        // Employee::create(['name' => 'Sample Employee']);

        // Uncomment to use factory if available
        // Employee::factory()->count(10)->create();
    }
}
