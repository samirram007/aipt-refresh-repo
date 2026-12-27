<?php

namespace App\Modules\TenantModules\v1\UserRole\Database\Seeders;

use App\Modules\TenantModules\v1\UserRole\Models\UserRole;
use Illuminate\Database\Seeder;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        UserRole::create(['name' => 'Sample UserRole']);

        // Uncomment to use factory if available
        // UserRole::factory()->count(10)->create();
    }
}
