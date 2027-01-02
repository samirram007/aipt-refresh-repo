<?php

namespace App\Modules\BaseModules\v1\Role\Database\Seeders;

use App\Modules\BaseModules\v1\Role\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Super Admin', 'code' => 'SUPER_ADMIN', 'status' => 'active'],
            ['name' => 'Admin', 'code' => 'ADMIN', 'status' => 'active'],
            ['name' => 'Developer', 'code' => 'DEVELOPER', 'status' => 'active'],
            ['name' => 'Manager', 'code' => 'MANAGER', 'status' => 'active'],
            ['name' => 'Employee', 'code' => 'EMPLOYEE', 'status' => 'active'],
            ['name' => 'Supplier', 'code' => 'SUPPLIER', 'status' => 'active'],
            ['name' => 'Agent', 'code' => 'AGENT', 'status' => 'active'],
            ['name' => 'Received Note Employee', 'code' => 'RECEIPT_NOTE_EMPLOYEE', 'status' => 'active'],
            ['name' => 'Delivery Note Employee', 'code' => 'DELIVERY_NOTE_EMPLOYEE', 'status' => 'active'],
            ['name' => 'Freight Employee', 'code' => 'FREIGHT_EMPLOYEE', 'status' => 'active'],
            ['name' => 'Conversion Employee', 'code' => 'CONVERSION_EMPLOYEE', 'status' => 'active'],
            ['name' => 'Physical Stock Employee', 'code' => 'PHYSICAL_STOCK_EMPLOYEE', 'status' => 'active'],
            ['name' => 'Opening Stock Employee', 'code' => 'OPENING_STOCK_EMPLOYEE', 'status' => 'active'],
        ];

        foreach ($roles as $role) {
            Role::query()->updateOrCreate(
                ['code' => $role['code']],
                $role,
            );
        }
    }
}
