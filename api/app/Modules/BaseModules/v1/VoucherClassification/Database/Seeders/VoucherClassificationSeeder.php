<?php

namespace App\Modules\BaseModules\v1\VoucherClassification\Database\Seeders;

use App\Modules\BaseModules\v1\VoucherType\Models\VoucherType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VoucherClassificationSeeder extends Seeder
{
    public function run(): void
    {
        DB::connection('tenant')->table('voucher_classifications')->delete();

        $typeUuidByCode = VoucherType::query()
            ->whereIn('code', ['PAYM', 'PURC', 'DLNT'])
            ->pluck('id', 'code');

        $rows = [
            [
                'name' => 'Simple',
                'code' => 'SIM',
                'voucher_type_code' => 'PAYM',
                'rules' => ['default_ledger' => 'Cash/Bank'],
                'description' => 'Single debit, single credit',
            ],
            [
                'name' => 'Compound',
                'code' => 'COM',
                'voucher_type_code' => 'PAYM',
                'rules' => ['multiple_credits' => true],
                'description' => 'Multiple debits or credits',
            ],
            [
                'name' => 'Primary',
                'code' => 'PRI',
                'voucher_type_code' => 'PURC',
                'rules' => ['tax_rate' => 18],
                'description' => 'Main document (e.g., challan)',
            ],
            [
                'name' => 'Collateral',
                'code' => 'COL',
                'voucher_type_code' => 'PURC',
                'rules' => ['supporting_doc' => true],
                'description' => 'Supporting document (e.g., RAKE-LOADING SLIP)',
            ],
            [
                'name' => 'Simple Delivery',
                'code' => 'SID',
                'voucher_type_code' => 'DLNT',
                'rules' => ['default_ledger' => 'Accounts Receivable'],
                'description' => 'Single debit, single credit',
            ],
            [
                'name' => 'GST Class',
                'code' => 'GST',
                'voucher_type_code' => 'DLNT',
                'rules' => ['tax_rate' => 18],
                'description' => 'With GST application',
            ],
        ];

        foreach ($rows as $row) {
            $voucherTypeId = $typeUuidByCode[$row['voucher_type_code']] ?? null;
            if ($voucherTypeId === null) {
                continue;
            }

            DB::connection('tenant')->table('voucher_classifications')->insert([
                'id' => (string) Str::uuid(),
                'name' => $row['name'],
                'code' => $row['code'],
                'description' => $row['description'],
                'status' => 'active',
                'voucher_type_id' => $voucherTypeId,
                'rules' => json_encode($row['rules']),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
