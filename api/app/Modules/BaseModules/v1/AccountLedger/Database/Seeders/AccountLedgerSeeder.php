<?php

namespace App\Modules\BaseModules\v1\AccountLedger\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AccountLedgerSeeder extends Seeder
{
    public function run(): void
    {
        DB::connection('company')->table('account_ledgers')->truncate();

        $now = now();

        $ledgers = [

            // ==============================
            // 🔹 ASSETS (1000001–)
            // ==============================
            [
                'id' => 1000001,
                'name' => 'Cash',
                'code' => 'CASH',
                'account_group_id' => 10001, // Cash-in-Hand
                'description' => 'Cash in hand',
                'is_system' => true,
                'is_hidden' => false,
            ],
            [
                'id' => 1000002,
                'name' => 'Bank Account',
                'code' => 'BANK',
                'account_group_id' => 10002, // Bank Accounts
                'description' => 'Default bank ledger',
                'is_system' => true,
                'is_hidden' => false,
            ],
            [
                'id' => 1000003,
                'name' => 'Accounts Receivable (Debtors)',
                'code' => 'DEBTORS',
                'account_group_id' => 10003, // Sundry Debtors
                'description' => 'Receivable balances from customers',
                'is_system' => true,
                'is_hidden' => false,
                // 'ledgerable_type' => 'customer'
            ],
            [
                'id' => 1000004,
                'name' => 'Stock-in-Hand',
                'code' => 'STOCK',
                'account_group_id' => 10004,
                'description' => 'Inventory of goods',
                'is_system' => true,
                'is_hidden' => false,
            ],
            [
                'id' => 1000005,
                'name' => 'Input CGST',
                'code' => 'INCGST',
                'account_group_id' => 20002,
                'description' => 'Input Central GST',
                'is_system' => true,
                'is_hidden' => false,
            ],
            [
                'id' => 1000006,
                'name' => 'Input SGST',
                'code' => 'INSGST',
                'account_group_id' => 20002,
                'description' => 'Input State GST',
                'is_system' => true,
                'is_hidden' => false,
            ],
            [
                'id' => 1000007,
                'name' => 'Input IGST',
                'code' => 'INIGST',
                'account_group_id' => 20002,
                'description' => 'Input Integrated GST',
                'is_system' => true,
                'is_hidden' => false,
            ],
            [
                'id' => 1000008,
                'name' => 'Opening Balance Adjustment',
                'code' => 'OPENBAL',
                'account_group_id' => 50001, // Equity adjustment
                'description' => 'Auto-adjustment for opening balances',
                'is_system' => true,
                'is_hidden' => true,
            ],

            // ==============================
            // 🔹 LIABILITIES (2000001–)
            // ==============================
            [
                'id' => 2000001,
                'name' => 'Accounts Payable (Creditors)',
                'code' => 'CREDITORS',
                'account_group_id' => 20001, // Sundry Creditors
                'description' => 'Vendor accounts payable',
                'is_system' => true,
                'is_hidden' => false,
                // 'ledgerable_type' => 'supplier'

            ],
            [
                'id' => 2000002,
                'name' => 'Duties & Taxes Payable',
                'code' => 'TAXPAY',
                'account_group_id' => 20002, // Duties & Taxes
                'description' => 'GST/VAT and statutory liabilities',
                'is_system' => true,
                'is_hidden' => false,
            ],
            [
                'id' => 2000003,
                'name' => 'Outstanding Expenses',
                'code' => 'OUTEXP',
                'account_group_id' => 20003,
                'description' => 'Accrued but unpaid expenses',
                'is_system' => false,
                'is_hidden' => false,
            ],
            [
                'id' => 2000004,
                'name' => 'Suspense Account',
                'code' => 'SUSPENSE',
                'account_group_id' => 20003,
                'description' => 'Auto-adjustment suspense ledger',
                'is_system' => true,
                'is_hidden' => true,
            ],
            [
                'id' => 2000005,
                'name' => 'Provision for Taxation',
                'code' => 'PROVTAX',
                'account_group_id' => 20003,
                'description' => 'Provision created for tax liability',
                'is_system' => true,
                'is_hidden' => false,
            ],
            [
                'id' => 2000006,
                'name' => 'Output CGST',
                'code' => 'OUTCGST',
                'account_group_id' => 20002,
                'description' => 'Output Central GST liability',
                'is_system' => true,
                'is_hidden' => false,
            ],
            [
                'id' => 2000007,
                'name' => 'Output SGST',
                'code' => 'OUTSGST',
                'account_group_id' => 20002,
                'description' => 'Output State GST liability',
                'is_system' => true,
                'is_hidden' => false,
            ],
            [
                'id' => 2000008,
                'name' => 'Output IGST',
                'code' => 'OUTIGST',
                'account_group_id' => 20002,
                'description' => 'Output Integrated GST liability',
                'is_system' => true,
                'is_hidden' => false,
            ],

            // ==============================
            // 🔹 INCOME (3000001–)
            // ==============================
            [
                'id' => 3000001,
                'name' => 'Sales Account',
                'code' => 'SALES',
                'account_group_id' => 30004,
                'description' => 'Sales of goods or services',
                'is_system' => true,
                'is_hidden' => false,
            ],
            [
                'id' => 3000002,
                'name' => 'Discount Received',
                'code' => 'DISCIN',
                'account_group_id' => 30002,
                'description' => 'Discounts received from suppliers',
                'is_system' => false,
                'is_hidden' => false,
            ],
            [
                'id' => 3000003,
                'name' => 'Interest Income',
                'code' => 'INTINC',
                'account_group_id' => 30002,
                'description' => 'Interest earned on deposits or loans',
                'is_system' => false,
                'is_hidden' => false,
            ],
            [
                'id' => 3000004,
                'name' => 'Foreign Exchange Gain',
                'code' => 'FXGAIN',
                'account_group_id' => 30002,
                'description' => 'Gain on currency revaluation',
                'is_system' => true,
                'is_hidden' => true,
            ],

            // ==============================
            // 🔹 EXPENSES (4000001–)
            // ==============================
            [
                'id' => 4000001,
                'name' => 'Purchase Account',
                'code' => 'PURCHASE',
                'account_group_id' => 40004,
                'description' => 'Purchase of goods or materials',
                'is_system' => true,
                'is_hidden' => false,
            ],
            [
                'id' => 4000002,
                'name' => 'Freight & Carriage',
                'code' => 'FREIGHT',
                'account_group_id' => 40002,
                'description' => 'Freight and delivery charges',
                'is_system' => false,
                'is_hidden' => false,
            ],
            [
                'id' => 4000003,
                'name' => 'Rent Expense',
                'code' => 'RENT',
                'account_group_id' => 40002,
                'description' => 'Rent for office or premises',
                'is_system' => false,
                'is_hidden' => false,
            ],
            [
                'id' => 4000004,
                'name' => 'Rounding Off',
                'code' => 'ROUND',
                'account_group_id' => 40002,
                'description' => 'Minor rounding adjustments',
                'is_system' => true,
                'is_hidden' => true,
            ],
            [
                'id' => 4000005,
                'name' => 'Exchange Difference Loss',
                'code' => 'FXLOSS',
                'account_group_id' => 40002,
                'description' => 'Loss due to currency revaluation',
                'is_system' => true,
                'is_hidden' => true,
            ],
            [
                'id' => 4000006,
                'name' => 'Salary Expense',
                'code' => 'SALARY',
                'account_group_id' => 40002,
                'description' => 'Employee salary and wages',
                'is_system' => false,
                'is_hidden' => false,
            ],

            // ==============================
            // 🔹 EQUITY (5000001–)
            // ==============================
            [
                'id' => 5000001,
                'name' => 'Capital Account',
                'code' => 'CAPITAL',
                'account_group_id' => 50001,
                'description' => 'Owner’s capital',
                'is_system' => true,
                'is_hidden' => false,
            ],
            [
                'id' => 5000002,
                'name' => 'Drawings',
                'code' => 'DRAWING',
                'account_group_id' => 50001,
                'description' => 'Withdrawals by proprietor',
                'is_system' => true,
                'is_hidden' => false,
            ],
            [
                'id' => 5000003,
                'name' => 'Profit & Loss Account',
                'code' => 'PLACC',
                'account_group_id' => 50002,
                'description' => 'System ledger for profit and loss summary',
                'is_system' => true,
                'is_hidden' => true,
            ],
        ];

        $groupCodeMap = [
            10001 => 'AS', 10002 => 'FA', 10003 => 'CA', 10004 => 'BA', 10005 => 'CH',
            10006 => 'DA', 10007 => 'LAA', 10008 => 'SD', 10009 => 'SIH', 10010 => 'MEA',
            20001 => 'LB', 20002 => 'CL', 20003 => 'SC', 20004 => 'DT', 20005 => 'PR',
            20006 => 'LL', 20007 => 'SL', 20008 => 'UL', 20009 => 'SUS',
            50001 => 'CAP', 50002 => 'RS', 50003 => 'DR',
            30001 => 'INC', 30002 => 'DI', 30003 => 'II', 30004 => 'SA', 30005 => 'OI',
            40001 => 'EXP', 40002 => 'DE', 40003 => 'IE', 40004 => 'PA', 40005 => 'COGS',
        ];

        $groups = DB::connection('company')->table('account_groups')->get(['id', 'code']);
        $groupUuidByCode = [];
        foreach ($groups as $group) {
            $groupUuidByCode[$group->code] = $group->id;
        }

        foreach ($ledgers as &$ledger) {
            $ledger['id'] = (string) Str::uuid();
            $oldGroupId = $ledger['account_group_id'] ?? null;
            $code = $oldGroupId !== null ? ($groupCodeMap[$oldGroupId] ?? null) : null;
            $ledger['account_group_id'] = $code !== null ? ($groupUuidByCode[$code] ?? null) : null;
            $ledger['status'] = $ledger['status'] ?? 'active';
            $ledger['icon'] = $ledger['icon'] ?? null;
            $ledger['description'] = $ledger['description'] ?? null;
            $ledger['ledgerable_id'] = null;
            $ledger['ledgerable_type'] = null;
            $ledger['created_at'] = $now;
            $ledger['updated_at'] = $now;
        }

        DB::connection('company')->table('account_ledgers')->insert($ledgers);
    }
}
