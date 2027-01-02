<?php

namespace App\Modules\BaseModules\v1\VoucherConfig\Services;

use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherClassificationGroup;
use App\Modules\BaseModules\v1\VoucherType\Models\VoucherType;

/**
 * Builds a valid starter configuration from the voucher type classification
 * and capabilities. The template uses the approved component registry only
 * and never hard-codes company ledger or group IDs.
 */
class VoucherConfigTemplateService
{
    /**
     * @return array<string, mixed>
     */
    public function build(VoucherType $voucherType): array
    {
        $defaults = (array) config('voucher_configuration.default_configuration', []);
        $capabilities = array_values(array_map('strval', (array) ($voucherType->capabilities ?? [])));
        $groupCode = (string) ($voucherType->classificationGroup?->code
            ?? VoucherClassificationGroup::query()->whereKey($voucherType->classification_group_id)->value('code')
            ?? 'accounting');

        if (! in_array($groupCode, ['accounting', 'inventory', 'orders', 'payroll'], true)) {
            $groupCode = 'accounting';
        }

        $components = $this->components($groupCode, $capabilities, $voucherType);
        $componentKeys = array_column($components, 'component_key');
        $hasTax = in_array('tax_details', $componentKeys, true) && in_array('tax', $capabilities, true);

        $configuration = $defaults;
        $configuration['entry_screen'] = ['components' => $components];
        $configuration['ledger_rules'] = ['rules' => []];
        $configuration['ledger_defaults'] = [];
        $configuration['mandatory_ledgers'] = [];
        $configuration['allocations'] = [];
        $configuration['automatic_entries'] = [];
        $configuration['tax'] = [
            'mode' => $hasTax ? 'exclusive' : 'none',
            'components' => $hasTax
                ? [
                    ['code' => 'CGST', 'rate' => '9'],
                    ['code' => 'SGST', 'rate' => '9'],
                ]
                : [],
            'rounding' => ['method' => 'half_up', 'precision' => 2],
        ];
        $configuration['round_off'] = array_merge($defaults['round_off'] ?? [], [
            'enabled' => true,
            'precision' => 2,
            'method' => 'half_up',
        ]);
        $configuration['inventory'] = $this->inventory($groupCode, $voucherType);
        $configuration['validation'] = [
            'must_balance' => true,
            'allow_zero_value' => false,
            'require_party' => in_array('party_ledger', $componentKeys, true),
        ];
        $configuration['numbering'] = array_merge($defaults['numbering'] ?? [], [
            'method' => 'automatic',
            'reset_frequency' => 'financial_year',
            'allocation_stage' => 'on_save',
            'gap_policy' => 'allow',
            'duplicate_policy' => 'deny',
        ]);
        $configuration['posting'] = [
            'auto_post' => false,
            'requires_approval' => false,
            'atomic' => true,
        ];

        return $configuration;
    }

    /**
     * @param  array<int, string>  $capabilities
     * @return array<int, array<string, mixed>>
     */
    private function components(string $groupCode, array $capabilities, VoucherType $voucherType): array
    {
        $keys = match ($groupCode) {
            'inventory' => [
                'party_ledger', 'item_grid', 'warehouse', 'quantity', 'unit', 'rate',
                'discount', 'tax_details', 'freight', 'batch_details',
                'shipping_details', 'delivery_details', 'narration', 'reference',
            ],
            'orders' => [
                'party_ledger', 'item_grid', 'quantity', 'unit', 'rate', 'discount',
                'tax_details', 'delivery_details', 'narration', 'reference',
            ],
            'payroll' => ['account_ledger', 'ledger_entries', 'narration', 'reference'],
            default => [
                'account_ledger', 'ledger_entries', 'tax_details', 'bill_allocation',
                'cost_centre', 'payment_mode', 'narration', 'reference',
            ],
        };

        if (! in_array('tax', $capabilities, true)) {
            $keys = array_values(array_diff($keys, ['tax_details']));
        }

        if (in_array($voucherType->code, ['RCVP', 'PAYM'], true)) {
            $keys = array_values(array_unique(array_merge($keys, ['payment_mode', 'bank_details'])));
        }

        $required = match ($groupCode) {
            'inventory' => ['item_grid', 'quantity', 'rate'],
            'orders' => ['party_ledger', 'item_grid'],
            default => ['account_ledger', 'ledger_entries'],
        };

        $components = [];

        foreach ($keys as $index => $key) {
            $components[] = [
                'component_key' => $key,
                'enabled' => true,
                'visibility' => 'visible',
                'required' => in_array($key, $required, true),
                'readonly' => false,
                'position' => $index + 1,
            ];
        }

        return $components;
    }

    /**
     * @return array<string, mixed>
     */
    private function inventory(string $groupCode, VoucherType $voucherType): array
    {
        $direction = match ($voucherType->code) {
            'SALE', 'DLNT', 'DBNT' => 'out',
            'PURC', 'RCNT', 'CRNT' => 'in',
            'TRNS' => 'transfer',
            'PHSK' => 'adjustment',
            default => 'none',
        };

        if ($groupCode === 'orders') {
            return [
                'effect' => 'reference_only',
                'stock_direction' => 'none',
                'require_warehouse' => false,
                'require_quantity' => true,
                'require_batch' => false,
                'require_serial' => false,
            ];
        }

        if ($groupCode !== 'inventory') {
            return [
                'effect' => 'none',
                'stock_direction' => 'none',
                'require_warehouse' => false,
                'require_quantity' => false,
                'require_batch' => false,
                'require_serial' => false,
            ];
        }

        return [
            'effect' => 'optional',
            'stock_direction' => $direction,
            'require_warehouse' => false,
            'require_quantity' => true,
            'require_batch' => false,
            'require_serial' => false,
        ];
    }
}
