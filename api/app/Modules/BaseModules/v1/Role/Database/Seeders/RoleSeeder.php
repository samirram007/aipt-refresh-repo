<?php

namespace App\Modules\BaseModules\v1\Role\Database\Seeders;

use App\Modules\BaseModules\v1\Role\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Super Admin',
                'code' => 'SUPER_ADMIN',
                'status' => 'active',
            ],
            [
                'name' => 'Admin',
                'code' => 'ADMIN',
                'status' => 'active',
            ],
            [
                'name' => 'Developer',
                'code' => 'DEVELOPER',
                'status' => 'active',
            ],
            [
                'name' => 'Manager',
                'code' => 'MANAGER',
                'status' => 'active',
            ],
            [
                'name' => 'Employee',
                'code' => 'EMPLOYEE',
                'status' => 'active',
            ],
            [
                'name' => 'Supplier',
                'code' => 'SUPPLIER',
                'status' => 'active',
            ],
            [
                'name' => 'Agent',
                'code' => 'AGENT',
                'status' => 'active',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['code' => $role['code']],
                $role
            );
        }

        // Ensure auto-increment starts after last seeded ID
        // \DB::statement("ALTER TABLE roles AUTO_INCREMENT = 10004;");
    }
}
