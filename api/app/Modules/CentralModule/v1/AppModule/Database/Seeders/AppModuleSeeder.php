<?php

namespace App\Modules\CentralModule\v1\AppModule\Database\Seeders;

use App\Modules\CentralModule\v1\AppModule\Models\AppModule;
use Illuminate\Database\Seeder;

class AppModuleSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            ['name' => 'User Management', 'code' => 'USER_MGMT', 'description' => 'Manage users, roles, and permissions', 'status' => 'active', 'icon' => 'IconUsers'],
            ['name' => 'Finance', 'code' => 'FINANCE', 'description' => 'Handles financial transactions, invoices, and ledgers', 'status' => 'active', 'icon' => 'FaMoneyBill'],
            ['name' => 'Inventory', 'code' => 'INVENTORY', 'description' => 'Manages stock items, batches, and warehouse data', 'status' => 'active', 'icon' => 'IconPackages'],
            ['name' => 'Sales', 'code' => 'SALES', 'description' => 'Sales orders, customers, and billing operations', 'status' => 'active', 'icon' => 'FaCartPlus'],
            ['name' => 'Purchase', 'code' => 'PURCHASE', 'description' => 'Supplier management and purchase order tracking', 'status' => 'active', 'icon' => 'FaShoppingBag'],
            ['name' => 'Reports', 'code' => 'REPORTS', 'description' => 'System-wide reporting and analytics', 'status' => 'active', 'icon' => 'FaChartLine'],
            ['name' => 'Payroll', 'code' => 'PAYROLL', 'description' => 'Employee management, salary processing, and payroll', 'status' => 'active', 'icon' => 'FaMoneyCheck'],
            ['name' => 'Masters', 'code' => 'MASTERS', 'description' => 'Core master data: chart of accounts, stock, party, organization', 'status' => 'active', 'icon' => 'FaIndustry'],
            ['name' => 'Administration', 'code' => 'ADMIN', 'description' => 'System administration: users, roles, permissions, settings', 'status' => 'active', 'icon' => 'FaUserShield'],
            ['name' => 'Transactions', 'code' => 'TRANSACTIONS', 'description' => 'Daily transactions: vouchers, payments, receipts, journals', 'status' => 'active', 'icon' => 'FaExchangeAlt'],
        ];

        foreach ($modules as $module) {
            AppModule::query()->updateOrCreate(
                ['code' => $module['code']],
                $module,
            );
        }
    }
}
