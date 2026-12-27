<?php

namespace App\Modules\TenantModules\v1\RolePermission\Database\Seeders;

use App\Modules\TenantModules\v1\RolePermission\Models\RolePermission;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        RolePermission::create(['name' => 'Sample RolePermission']);

        // Uncomment to use factory if available
        // RolePermission::factory()->count(10)->create();
    }
}
