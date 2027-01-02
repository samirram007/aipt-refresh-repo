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
        $connection = DB::connection('company');
        $typeUuidByCode = VoucherType::query()
            ->pluck('id', 'code')
            ->all();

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

            $exists = $connection->table('voucher_classifications')->where('code', $row['code'])->exists();

            if ($exists) {
                $connection->table('voucher_classifications')->where('code', $row['code'])->update([
                    'name' => $row['name'],
                    'description' => $row['description'],
                    'status' => 'active',
                    'voucher_type_id' => $voucherTypeId,
                    'rules' => json_encode($row['rules']),
                    'company_id' => null,
                    'is_active' => true,
                    'updated_at' => now(),
                ]);
            } else {
                $connection->table('voucher_classifications')->insert([
                    'id' => (string) Str::uuid(),
                    'name' => $row['name'],
                    'code' => $row['code'],
                    'description' => $row['description'],
                    'status' => 'active',
                    'voucher_type_id' => $voucherTypeId,
                    'rules' => json_encode($row['rules']),
                    'company_id' => null,
                    'is_default' => false,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $classifiedTypeIds = $connection->table('voucher_classifications')
            ->pluck('voucher_type_id')
            ->all();

        $defaultByType = $connection->table('voucher_classifications')
            ->where('is_default', true)
            ->pluck('voucher_type_id')
            ->all();

        foreach (VoucherType::query()->orderBy('name')->get() as $voucherType) {
            if (in_array($voucherType->id, $classifiedTypeIds, true)) {
                if (! in_array($voucherType->id, $defaultByType, true)) {
                    $connection->table('voucher_classifications')
                        ->where('voucher_type_id', $voucherType->id)
                        ->orderBy('created_at')
                        ->limit(1)
                        ->update(['is_default' => true, 'updated_at' => now()]);
                }

                continue;
            }

            $code = strtoupper((string) ($voucherType->code ?: Str::slug($voucherType->name, '_')));
            $code = trim($code, '_') ?: 'TYPE';
            $classificationCode = substr($code, 0, 40).'-STD';
            $classificationName = substr($voucherType->name.' Standard', 0, 255);

            $connection->table('voucher_classifications')->insert([
                'id' => (string) Str::uuid(),
                'name' => $classificationName,
                'code' => $classificationCode,
                'description' => 'Standard classification for '.$voucherType->name,
                'status' => 'active',
                'voucher_type_id' => $voucherType->id,
                'rules' => json_encode([]),
                'company_id' => null,
                'is_default' => true,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
