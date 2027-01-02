<?php

namespace App\Modules\CentralModule\v1\AppModuleFeature\Database\Seeders;

use App\Modules\CentralModule\v1\AppModule\Models\AppModule;
use App\Modules\CentralModule\v1\AppModuleFeature\Models\AppModuleFeature;
use Illuminate\Database\Seeder;

class AppModuleFeatureSeeder extends Seeder
{
    public function run(): void
    {
        $modules = AppModule::query()->pluck('id', 'code');

        $features = [
            // User Management
            ['USER_MGMT', 'View', 'USER_MGMT_VIEW', 'List'],
            ['USER_MGMT', 'Create', 'USER_MGMT_CREATE', 'FaPlusSquare'],
            ['USER_MGMT', 'Edit', 'USER_MGMT_EDIT', 'ClipboardPen'],
            ['USER_MGMT', 'Delete', 'USER_MGMT_DELETE', 'FaTrash'],
            // Finance
            ['FINANCE', 'View', 'FINANCE_VIEW', 'ReceiptText'],
            ['FINANCE', 'Create', 'FINANCE_CREATE', 'FaPlusSquare'],
            ['FINANCE', 'Edit', 'FINANCE_EDIT', 'ClipboardPen'],
            ['FINANCE', 'Delete', 'FINANCE_DELETE', 'FaTrash'],
            ['FINANCE', 'Approve', 'FINANCE_APPROVE', 'CheckCheck'],
            // Inventory
            ['INVENTORY', 'View', 'INVENTORY_VIEW', 'Package'],
            ['INVENTORY', 'Create', 'INVENTORY_CREATE', 'FaPlusSquare'],
            ['INVENTORY', 'Edit', 'INVENTORY_EDIT', 'ClipboardPen'],
            ['INVENTORY', 'Delete', 'INVENTORY_DELETE', 'FaTrash'],
            ['INVENTORY', 'Transfer', 'INVENTORY_TRANSFER', 'FaExchangeAlt'],
            // Sales
            ['SALES', 'View', 'SALES_VIEW', 'ShoppingCart'],
            ['SALES', 'Create', 'SALES_CREATE', 'FaPlusSquare'],
            ['SALES', 'Edit', 'SALES_EDIT', 'ClipboardPen'],
            ['SALES', 'Delete', 'SALES_DELETE', 'FaTrash'],
            ['SALES', 'Dispatch', 'SALES_DISPATCH', 'FaTruck'],
            // Purchase
            ['PURCHASE', 'View', 'PURCHASE_VIEW', 'FaShoppingBag'],
            ['PURCHASE', 'Create', 'PURCHASE_CREATE', 'FaPlusSquare'],
            ['PURCHASE', 'Edit', 'PURCHASE_EDIT', 'ClipboardPen'],
            ['PURCHASE', 'Delete', 'PURCHASE_DELETE', 'FaTrash'],
            ['PURCHASE', 'Receive', 'PURCHASE_RECEIVE', 'FaFileImport'],
            // Reports
            ['REPORTS', 'View', 'REPORTS_VIEW', 'ChartBar'],
            ['REPORTS', 'Export', 'REPORTS_EXPORT', 'FaFileExport'],
            ['REPORTS', 'Print', 'REPORTS_PRINT', 'FaFileInvoice'],
            // Payroll
            ['PAYROLL', 'View', 'PAYROLL_VIEW', 'IconUsers'],
            ['PAYROLL', 'Create', 'PAYROLL_CREATE', 'FaPlusSquare'],
            ['PAYROLL', 'Edit', 'PAYROLL_EDIT', 'ClipboardPen'],
            ['PAYROLL', 'Delete', 'PAYROLL_DELETE', 'FaTrash'],
            ['PAYROLL', 'Process', 'PAYROLL_PROCESS', 'FaMoneyCheck'],
            // Masters
            ['MASTERS', 'View', 'MASTERS_VIEW', 'Building2'],
            ['MASTERS', 'Create', 'MASTERS_CREATE', 'FaPlusSquare'],
            ['MASTERS', 'Edit', 'MASTERS_EDIT', 'ClipboardPen'],
            ['MASTERS', 'Delete', 'MASTERS_DELETE', 'FaTrash'],
            // Administration
            ['ADMIN', 'View', 'ADMIN_VIEW', 'Settings'],
            ['ADMIN', 'Create', 'ADMIN_CREATE', 'FaPlusSquare'],
            ['ADMIN', 'Edit', 'ADMIN_EDIT', 'ClipboardPen'],
            ['ADMIN', 'Delete', 'ADMIN_DELETE', 'FaTrash'],
            // Transactions
            ['TRANSACTIONS', 'View', 'TRANSACTIONS_VIEW', 'Receipt'],
            ['TRANSACTIONS', 'Create', 'TRANSACTIONS_CREATE', 'FaPlusSquare'],
            ['TRANSACTIONS', 'Edit', 'TRANSACTIONS_EDIT', 'ClipboardPen'],
            ['TRANSACTIONS', 'Delete', 'TRANSACTIONS_DELETE', 'FaTrash'],
            ['TRANSACTIONS', 'Approve', 'TRANSACTIONS_APPROVE', 'CheckCheck'],
            ['TRANSACTIONS', 'Cancel', 'TRANSACTIONS_CANCEL', 'FaBan'],
        ];

        foreach ($features as [$moduleCode, $name, $code, $icon]) {
            $moduleId = $modules[$moduleCode] ?? null;

            if (! $moduleId) {
                $this->command?->warn("AppModule '{$moduleCode}' not found for feature '{$code}'.");

                continue;
            }

            AppModuleFeature::query()->updateOrCreate(
                ['code' => $code],
                [
                    'app_module_id' => $moduleId,
                    'name' => $name,
                    'icon' => $icon,
                    'status' => 'active',
                ],
            );
        }
    }
}
