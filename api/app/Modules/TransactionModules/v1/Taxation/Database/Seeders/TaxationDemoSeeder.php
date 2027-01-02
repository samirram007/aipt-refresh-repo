<?php

namespace App\Modules\TransactionModules\v1\Taxation\Database\Seeders;

use App\Modules\TransactionModules\v1\Taxation\Models\CompanyTaxRegistration;
use App\Modules\TransactionModules\v1\Taxation\Models\GstTaxSlab;
use App\Modules\TransactionModules\v1\Taxation\Models\PartyTaxProfile;
use App\Modules\TransactionModules\v1\Taxation\Models\TaxHsnSacMaster;
use App\Modules\TransactionModules\v1\Taxation\Models\TaxLedgerMapping;
use App\Modules\TransactionModules\v1\Taxation\Models\TdsTcsSection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Standard demo tax data for a company database. Safe to re-run.
 *
 * Slab precedence (highest first): item > item group > ledger > HSN/SAC > company default.
 */
class TaxationDemoSeeder extends Seeder
{
    private const EFFECTIVE_FROM = '2026-04-01';

    public function __construct(private ?string $companyId = null) {}

    public function run(): void
    {
        $this->seedRegistration();
        $hsnIds = $this->seedHsnMasters();
        $ledgerIds = $this->ledgerIds();
        $this->seedLedgerMappings($ledgerIds['by_code']);
        $sectionIds = $this->seedTdsTcsSections($ledgerIds['by_code']);
        $this->seedPartyProfiles($ledgerIds['by_code'], $sectionIds);
        $this->seedSlabs($hsnIds, $ledgerIds['by_code']);
    }

    private function seedRegistration(): void
    {
        CompanyTaxRegistration::query()->updateOrCreate(
            ['company_id' => $this->companyId, 'gstin' => '27ABCDE1234F1Z5'],
            [
                'state_code' => '27',
                'registration_type' => 'REGULAR',
                'pan_number' => 'ABCDE1234F',
                'einvoice_enabled' => true,
                'ewaybill_enabled' => true,
                'ewaybill_threshold' => 50000,
                'effective_from' => self::EFFECTIVE_FROM,
                'is_active' => true,
            ],
        );
    }

    /**
     * @return array<string, string>
     */
    private function seedHsnMasters(): array
    {
        $rows = [
            ['code' => '1001', 'code_type' => 'HSN', 'description' => 'Wheat and meslin'],
            ['code' => '1006', 'code_type' => 'HSN', 'description' => 'Rice'],
            ['code' => '25232930', 'code_type' => 'HSN', 'description' => 'Portland cement, other'],
            ['code' => '84713010', 'code_type' => 'HSN', 'description' => 'Portable digital automatic data processing machines'],
            ['code' => '998313', 'code_type' => 'SAC', 'description' => 'Information technology consulting and support services'],
        ];

        $ids = [];
        foreach ($rows as $row) {
            $record = TaxHsnSacMaster::query()->updateOrCreate(
                ['company_id' => $this->companyId, 'code' => $row['code']],
                [
                    'code_type' => $row['code_type'],
                    'description' => $row['description'],
                    'is_active' => true,
                ],
            );
            $ids[$row['code']] = (string) $record->id;
        }

        return $ids;
    }

    /**
     * @return array{by_code: array<string, string>}
     */
    private function ledgerIds(): array
    {
        $byCode = [];
        $rows = DB::connection('company')->table('account_ledgers')->get(['id', 'code']);
        foreach ($rows as $row) {
            if ($row->code) {
                $byCode[strtoupper((string) $row->code)] = (string) $row->id;
            }
        }

        $stockGroupId = function (string $code): ?string {
            $id = DB::connection('company')->table('stock_groups')->where('code', $code)->value('id');

            return $id ? (string) $id : null;
        };

        return [
            'by_code' => $byCode,
            'groups' => [
                'ELEC' => $stockGroupId('ELEC'),
                'FG' => $stockGroupId('FG'),
                'RAW' => $stockGroupId('RAW'),
            ],
        ];
    }

    /**
     * @param  array<string, string>  $ledgers
     */
    private function seedLedgerMappings(array $ledgers): void
    {
        $mappings = [
            ['CGST', 'OUTPUT', 'OUTCGST'],
            ['SGST', 'OUTPUT', 'OUTSGST'],
            ['IGST', 'OUTPUT', 'OUTIGST'],
            ['CESS', 'OUTPUT', 'TAXPAY'],
            ['CGST', 'INPUT', 'INCGST'],
            ['SGST', 'INPUT', 'INSGST'],
            ['IGST', 'INPUT', 'INIGST'],
            ['CESS', 'INPUT', 'TAXPAY'],
            ['RCM_IGST_PAYABLE', 'RCM', 'TAXPAY'],
            ['RCM_CGST_PAYABLE', 'RCM', 'TAXPAY'],
            ['RCM_SGST_PAYABLE', 'RCM', 'TAXPAY'],
            ['RCM_CESS_PAYABLE', 'RCM', 'TAXPAY'],
            ['RCM_ITC_RECEIVABLE', 'RCM', 'INCGST'],
        ];

        foreach ($mappings as [$component, $direction, $ledgerCode]) {
            $ledgerId = $ledgers[$ledgerCode] ?? null;
            if (! $ledgerId) {
                continue;
            }
            TaxLedgerMapping::query()->updateOrCreate(
                [
                    'company_id' => $this->companyId,
                    'tax_component' => $component,
                    'direction' => $direction,
                    'rate_percent' => null,
                ],
                ['account_ledger_id' => $ledgerId],
            );
        }
    }

    /**
     * @param  array<string, string>  $ledgers
     * @return array<string, string>
     */
    private function seedTdsTcsSections(array $ledgers): array
    {
        $payable = $ledgers['TAXPAY'] ?? null;
        if (! $payable) {
            return [];
        }

        $sections = [
            ['TDS', '194C', 'Contractor payments', 30000, 0, 1, 20],
            ['TDS', '194J', 'Professional or technical services', 30000, 0, 10, 20],
            ['TDS', '194I', 'Rent', 0, 240000, 10, 20],
            ['TCS', '206C(1H)', 'Sale of goods', 0, 5000000, 0.1, 0.1],
        ];

        $ids = [];
        foreach ($sections as [$category, $code, $nature, $single, $annual, $withPan, $withoutPan]) {
            $record = TdsTcsSection::query()->updateOrCreate(
                [
                    'company_id' => $this->companyId,
                    'tax_category' => $category,
                    'section_code' => $code,
                    'effective_from' => self::EFFECTIVE_FROM,
                ],
                [
                    'nature_of_payment' => $nature,
                    'single_txn_threshold' => $single,
                    'annual_aggregate_threshold' => $annual,
                    'rate_with_pan' => $withPan,
                    'rate_without_pan' => $withoutPan,
                    'payable_ledger_id' => $payable,
                    'is_active' => true,
                ],
            );
            $ids[$code] = (string) $record->id;
        }

        return $ids;
    }

    /**
     * @param  array<string, string>  $ledgers
     * @param  array<string, string>  $sections
     */
    private function seedPartyProfiles(array $ledgers, array $sections): void
    {
        if (! empty($ledgers['DEBTORS'])) {
            PartyTaxProfile::query()->updateOrCreate(
                ['account_ledger_id' => $ledgers['DEBTORS']],
                [
                    'gst_registration_type' => 'REGULAR',
                    'gstin' => '27AAAAA1111A1Z5',
                    'pan' => 'AAAAA1111A',
                    'state_code' => '27',
                    'is_tds_applicable' => false,
                    'is_tcs_applicable' => false,
                ],
            );
        }

        if (! empty($ledgers['CREDITORS'])) {
            PartyTaxProfile::query()->updateOrCreate(
                ['account_ledger_id' => $ledgers['CREDITORS']],
                [
                    'gst_registration_type' => 'REGULAR',
                    'gstin' => '27BBBBB2222B1Z5',
                    'pan' => 'BBBBB2222B',
                    'state_code' => '27',
                    'is_tds_applicable' => ! empty($sections['194J']),
                    'default_tds_section_id' => $sections['194J'] ?? null,
                    'is_tcs_applicable' => false,
                ],
            );
        }
    }

    /**
     * @param  array<string, string>  $hsnIds
     * @param  array<string, string>  $ledgers
     */
    private function seedSlabs(array $hsnIds, array $ledgers): void
    {
        $items = DB::connection('company')->table('stock_items')->get(['id', 'code', 'stock_group_id', 'name']);
        $itemByCode = [];
        foreach ($items as $item) {
            if ($item->code) {
                $itemByCode[strtoupper((string) $item->code)] = $item;
            }
        }
        $groupIds = DB::connection('company')->table('stock_groups')
            ->whereIn('name', ['Building Materials', 'Finished Goods', 'Raw Materials', 'Electronics'])
            ->pluck('id', 'name');

        $upsert = function (array $scope, array $values) {
            GstTaxSlab::query()->updateOrCreate(
                array_merge(['company_id' => $this->companyId, 'effective_from' => self::EFFECTIVE_FROM], $scope),
                array_merge([
                    'taxability_type' => 'TAXABLE',
                    'min_unit_price' => 0,
                    'max_unit_price' => null,
                    'is_reverse_charge' => false,
                    'cess_rate' => 0,
                    'cess_flat_per_unit' => 0,
                ], $values),
            );
        };

        // 1. Company default.
        $upsert(
            ['hsn_sac_id' => null, 'stock_item_id' => null, 'stock_group_id' => null, 'account_ledger_id' => null],
            ['igst_rate' => 18, 'cgst_rate' => 9, 'sgst_rate' => 9],
        );

        // 2. Ledger level.
        foreach (['SALES', 'PURCHASE'] as $ledgerCode) {
            if (! empty($ledgers[$ledgerCode])) {
                $upsert(
                    ['hsn_sac_id' => null, 'stock_item_id' => null, 'stock_group_id' => null, 'account_ledger_id' => $ledgers[$ledgerCode]],
                    ['igst_rate' => 18, 'cgst_rate' => 9, 'sgst_rate' => 9],
                );
            }
        }
        if (! empty($ledgers['FREIGHT'])) {
            $upsert(
                ['hsn_sac_id' => null, 'stock_item_id' => null, 'stock_group_id' => null, 'account_ledger_id' => $ledgers['FREIGHT']],
                ['igst_rate' => 5, 'cgst_rate' => 2.5, 'sgst_rate' => 2.5],
            );
        }

        // 3. Item group level.
        foreach (['Electronics' => 18, 'Finished Goods' => 18, 'Raw Materials' => 18, 'Building Materials' => 18] as $groupName => $rate) {
            $groupId = $groupIds[$groupName] ?? null;
            if (! $groupId) {
                continue;
            }
            $upsert(
                ['hsn_sac_id' => null, 'stock_item_id' => null, 'stock_group_id' => (string) $groupId, 'account_ledger_id' => null],
                ['igst_rate' => $rate, 'cgst_rate' => round($rate / 2, 2), 'sgst_rate' => round($rate / 2, 2)],
            );
        }

        // 4. HSN / SAC level.
        foreach (['1001' => ['NIL_RATED', 0], '1006' => ['NIL_RATED', 0], '25232930' => ['TAXABLE', 28], '84713010' => ['TAXABLE', 18], '998313' => ['TAXABLE', 18]] as $code => [$taxability, $rate]) {
            $hsnId = $hsnIds[$code] ?? null;
            if (! $hsnId) {
                continue;
            }
            $upsert(
                ['hsn_sac_id' => $hsnId, 'stock_item_id' => null, 'stock_group_id' => null, 'account_ledger_id' => null],
                [
                    'taxability_type' => $taxability,
                    'igst_rate' => $rate,
                    'cgst_rate' => round($rate / 2, 2),
                    'sgst_rate' => round($rate / 2, 2),
                ],
            );
        }

        // 5. Item level override.
        if (! empty($itemByCode['FPCUCLH1240000'])) {
            $item = $itemByCode['FPCUCLH1240000'];
            $upsert(
                ['hsn_sac_id' => null, 'stock_item_id' => (string) $item->id, 'stock_group_id' => null, 'account_ledger_id' => null],
                ['igst_rate' => 28, 'cgst_rate' => 14, 'sgst_rate' => 14],
            );
        }
    }
}
