<?php

namespace App\Modules\CentralModule\v1\AppModuleFeature\Database\Seeders;

use App\Modules\CentralModule\v1\AppModule\Models\AppModule;
use App\Modules\CentralModule\v1\AppModuleFeature\Models\AppModuleFeature;
use Illuminate\Database\Seeder;

class MenuFeatureSeeder extends Seeder
{
    public function run(): void
    {
        $adminModuleId = AppModule::query()->where('code', 'ADMIN')->value('id');

        if (! $adminModuleId) {
            $this->command?->warn('Administration module not found. Run AppModuleSeeder first.');

            return;
        }

        $menuFeatures = [
            ['General Menu', 'GENERAL_MENU_VIEW', 'LayoutDashboard'],
            ['Dashboard Menu', 'DASHBOARD_MENU_VIEW', 'LayoutDashboard'],
            ['Transaction Menu', 'TRANSACTION_MENU_VIEW', 'Book'],
            ['Accounts Menu', 'ACCOUNTS_MENU_VIEW', 'Book'],
            ['Vouchers Menu', 'VOUCHERS_MENU_VIEW', 'ClipboardList'],
            ['Reversing Journal View', 'REVERSING_JOURNAL_VIEW', 'ArrowsExchange'],
            ['Received (GRN) Menu', 'RECEIPT_NOTE_MENU_VIEW', 'TruckDelivery'],
            ['Delivery Note Menu', 'DELIVERY_NOTE_MENU_VIEW', 'Truck'],
            ['Conversion Menu', 'CONVERSION_MENU_VIEW', 'ClipboardType'],
            ['Physical Stock Menu', 'PHYSICAL_STOCK_MENU_VIEW', 'Checklist'],
            ['Opening Stock Menu', 'OPENING_STOCK_MENU_VIEW', 'PackageOpen'],
            ['Day Book Menu', 'DAYBOOK_MENU_VIEW', 'Book'],
            ['Master Menu', 'MASTER_MENU_VIEW', 'NotebookTabs'],
            ['Organization Menu', 'ORGANIZATION_MENU_VIEW', 'Building2'],
            ['Company Menu', 'COMPANY_MENU_VIEW', 'Building2'],
            ['Fiscal Year Menu', 'FISCAL_YEAR_MENU_VIEW', 'ClipboardList'],
            ['Currency Menu', 'CURRENCY_MENU_VIEW', 'Coin'],
            ['Country Menu', 'COUNTRY_MENU_VIEW', 'Map'],
            ['State Menu', 'STATE_MENU_VIEW', 'MapPin'],
            ['Chart of Accounts Menu', 'CHART_OF_ACCOUNTS_MENU_VIEW', 'ListDetails'],
            ['Account Ledger Menu', 'ACCOUNT_LEDGER_MENU_VIEW', 'Notebook'],
            ['Voucher Type Menu', 'VOUCHER_TYPE_MENU_VIEW', 'Receipt'],
            ['Party Menu', 'PARTY_MENU_VIEW', 'Users'],
            ['Distributor Menu', 'DISTRIBUTOR_MENU_VIEW', 'TruckDelivery'],
            ['Supplier Menu', 'SUPPLIER_MENU_VIEW', 'Truck'],
            ['Transporter Menu', 'TRANSPORTER_MENU_VIEW', 'Route'],
            ['Inventory Menu', 'INVENTORY_MENU_VIEW', 'WarehouseIcon'],
            ['Stock Item Menu', 'STOCK_ITEM_MENU_VIEW', 'Packages'],
            ['Stock Group Menu', 'STOCK_GROUP_MENU_VIEW', 'ListDetails'],
            ['Stock Category Menu', 'STOCK_CATEGORY_MENU_VIEW', 'Checklist'],
            ['Stock Unit Menu', 'STOCK_UNIT_MENU_VIEW', 'Scale'],
            ['Godown Menu', 'GODOWN_MENU_VIEW', 'BuildingWarehouse'],
            ['Payroll Menu', 'PAYROLL_MENU_VIEW', 'HandCoinsIcon'],
            ['Employee Menu', 'EMPLOYEE_MENU_VIEW', 'Users'],
            ['Department Menu', 'DEPARTMENT_MENU_VIEW', 'Building2'],
            ['Designation Menu', 'DESIGNATION_MENU_VIEW', 'UserCheck'],
            ['Statutory Menu', 'STATUTORY_MENU_VIEW', 'LandmarkIcon'],
            ['Miscellaneous Menu', 'MISCELLANEOUS_MENU_VIEW', 'MichelinStar'],
            ['Delivery Places Menu', 'DELIVERY_PLACES_MENU_VIEW', 'LocationBolt'],
            ['Delivery Routes Menu', 'DELIVERY_ROUTES_MENU_VIEW', 'Route2'],
            ['Administration Menu', 'ADMINISTRATION_MENU_VIEW', 'Settings'],
            ['User Menu', 'USER_MENU_VIEW', 'Users'],
            ['Role Menu', 'ROLE_MENU_VIEW', 'Radar2'],
            ['Permission Menu', 'PERMISSION_MENU_VIEW', 'PremiumRights'],
            ['App Module Menu', 'APP_MODULE_MENU_VIEW', 'Apps'],
            ['App Feature Menu', 'APP_FEATURE_MENU_VIEW', 'PaperBag'],
            ['Menu Manager View', 'MENU_MANAGER_VIEW', 'ListDetails'],
            ['Menu View', 'MENU_VIEW', 'ListDetails'],
            ['App Module Feature View', 'APP_MODULE_FEATURE_VIEW', 'PaperBag'],
            ['Reports Menu', 'REPORTS_MENU_VIEW', 'ChartBar'],
            ['Balance Sheet Menu', 'BALANCE_SHEET_MENU_VIEW', 'Scale'],
            ['Profit Loss Menu', 'PROFIT_LOSS_MENU_VIEW', 'TrendingUp'],
            ['Day Book Self Menu', 'DAYBOOK_SELF_MENU_VIEW', 'UserCheck'],
            ['Receipt Book Menu', 'RECEIPTBOOK_MENU_VIEW', 'Receipt'],
            ['Distributor Book Menu', 'DISTRIBUTORBOOK_MENU_VIEW', 'TruckDelivery'],
            ['Stock Summary Menu', 'STOCKSUMMARY_MENU_VIEW', 'Packages'],
            ['Stock Report Menu', 'STOCK_PERIODIC_REPORT_MENU_VIEW', 'ChartBar'],
            ['Opening Entry Report', 'OPENING_ENTRY_REPORT_MENU_VIEW', 'DoorEnter'],
            ['Freight Menu', 'FREIGHT_MENU_VIEW', 'Truck'],
            ['Freight Report Menu', 'FREIGHT_REPORT_MENU_VIEW', 'FileText'],
            ['Receipt Note Report Menu', 'RECEIPT_NOTE_REPORT_MENU_VIEW', 'FileText'],
            ['Delivery Note Report Menu', 'DELIVERY_NOTE_REPORT_MENU_VIEW', 'FileText'],
            ['Conversion Journal Report Menu', 'CONVERSION_JOURNAL_REPORT_MENU_VIEW', 'FileText'],
            ['Manufacturing Journal Report Menu', 'MANUFACTURING_JOURNAL_REPORT_MENU_VIEW', 'BuildingFactory'],
            ['Opening Stock Reports Menu', 'OPENING_STOCK_REPORT_MENU_VIEW', 'Scale'],
            ['Year End Process Menu', 'YEAR_END_PROCESS_MENU_VIEW', 'Archive'],
            ['Close Fiscal Year Menu', 'CLOSE_FISCAL_YEAR_MENU_VIEW', 'Archive'],
            ['Opening Journal Menu', 'OPENING_JOURNAL_MENU_VIEW', 'DoorEnter'],
            ['Opening Balance Setup Menu', 'OPENING_BALANCE_MENU_VIEW', 'Scale'],
            ['Settings Menu', 'SETTINGS_MENU_VIEW', 'Settings'],
            ['Help Center Menu', 'HELP_CENTER_MENU_VIEW', 'Help'],
        ];

        foreach ($menuFeatures as [$name, $code, $icon]) {
            AppModuleFeature::query()->updateOrCreate(
                ['code' => $code],
                [
                    'app_module_id' => $adminModuleId,
                    'name' => $name,
                    'icon' => $icon,
                    'status' => 'active',
                ],
            );
        }
    }
}
