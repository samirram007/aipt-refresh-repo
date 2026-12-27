<?php

namespace App\Modules\TenantModules\v1\VoucherConfig\Services;

use App\Modules\TenantModules\v1\AccountGroup\Models\AccountGroup;
use App\Modules\TenantModules\v1\AccountLedger\Models\AccountLedger;

/**
 * Validates a voucher configuration document without executing any of it.
 * All referenced records are checked server-side.
 */
class VoucherConfigurationValidator
{
    public function __construct(private VoucherComponentRegistry $components) {}

    /**
     * @param  array<string, mixed>  $configuration
     * @return array<int, array{path: string, message: string}>
     */
    public function validate(array $configuration): array
    {
        $errors = [];

        $defaults = (array) config('voucher_configuration.default_configuration', []);
        $unknown = array_diff(array_keys($configuration), array_keys($defaults));

        foreach ($unknown as $key) {
            $errors[] = $this->error($key, 'Unknown configuration section.');
        }

        $errors = array_merge($errors, $this->validateEntryScreen($configuration));
        $errors = array_merge($errors, $this->validateValidationSection($configuration));
        $errors = array_merge($errors, $this->validateLedgerReferences($configuration));
        $errors = array_merge($errors, $this->validateTax($configuration));
        $errors = array_merge($errors, $this->validateRoundOff($configuration));
        $errors = array_merge($errors, $this->validateInventory($configuration));
        $errors = array_merge($errors, $this->validateAllocations($configuration));
        $errors = array_merge($errors, $this->validateAutomaticEntries($configuration));
        $errors = array_merge($errors, $this->validateNumbering($configuration));

        return $errors;
    }

    /**
     * @param  array<string, mixed>  $configuration
     * @return array<int, array{path: string, message: string}>
     */
    private function validateEntryScreen(array $configuration): array
    {
        $errors = [];
        $components = $configuration['entry_screen']['components'] ?? null;

        if (! is_array($components)) {
            return [$this->error('entry_screen.components', 'Components must be a list.')];
        }

        $seen = [];

        foreach ($components as $index => $component) {
            $path = "entry_screen.components.{$index}";

            if (! is_array($component)) {
                $errors[] = $this->error($path, 'Component entry must be an object.');

                continue;
            }

            $key = (string) ($component['component_key'] ?? '');

            if (! $this->components->has($key)) {
                $errors[] = $this->error($path.'.component_key', "Unsupported component [{$key}].");

                continue;
            }

            $definition = $this->components->get($key);

            if (! $definition['multiple'] && isset($seen[$key])) {
                $errors[] = $this->error($path.'.component_key', "Component [{$key}] cannot be repeated.");
            }

            $seen[$key] = true;

            $visibility = $component['visibility'] ?? 'visible';

            if (! in_array($visibility, ['visible', 'hidden', 'conditional'], true)) {
                $errors[] = $this->error($path.'.visibility', 'Visibility must be visible, hidden or conditional.');
            }

            if ($visibility === 'conditional' && empty($component['conditions'])) {
                $errors[] = $this->error($path.'.conditions', 'Conditional components need at least one condition.');
            }

            $settings = (array) ($component['settings'] ?? []);
            $allowedSettings = (array) ($definition['settings_schema'] ?? []);
            $unknownSettings = array_diff(array_keys($settings), $allowedSettings);

            foreach ($unknownSettings as $setting) {
                $errors[] = $this->error($path.".settings.{$setting}", 'Unsupported component setting.');
            }
        }

        return $errors;
    }

    /**
     * @param  array<string, mixed>  $configuration
     * @return array<int, array{path: string, message: string}>
     */
    private function validateValidationSection(array $configuration): array
    {
        if (($configuration['validation']['must_balance'] ?? true) !== true) {
            return [$this->error('validation.must_balance', 'Balanced postings cannot be disabled.')];
        }

        return [];
    }

    /**
     * @param  array<string, mixed>  $configuration
     * @return array<int, array{path: string, message: string}>
     */
    private function validateLedgerReferences(array $configuration): array
    {
        $errors = [];
        $ledgerIds = [];
        $groupIds = [];

        foreach ((array) ($configuration['ledger_defaults'] ?? []) as $index => $default) {
            if (! empty($default['ledger_id'])) {
                $ledgerIds[] = ['ledger_defaults.'.$index.'.ledger_id', $default['ledger_id']];
            }

            if (! empty($default['group_id'])) {
                $groupIds[] = ['ledger_defaults.'.$index.'.group_id', $default['group_id']];
            }
        }

        foreach ((array) ($configuration['mandatory_ledgers'] ?? []) as $index => $ledgerId) {
            if (is_string($ledgerId)) {
                $ledgerIds[] = ['mandatory_ledgers.'.$index, $ledgerId];
            }
        }

        foreach ((array) ($configuration['ledger_rules']['rules'] ?? []) as $index => $rule) {
            if (! empty($rule['ledger_id'])) {
                $ledgerIds[] = ['ledger_rules.rules.'.$index.'.ledger_id', $rule['ledger_id']];
            }

            if (! empty($rule['group_id'])) {
                $groupIds[] = ['ledger_rules.rules.'.$index.'.group_id', $rule['group_id']];
            }
        }

        foreach ((array) ($configuration['allocations'] ?? []) as $index => $allocation) {
            if (! empty($allocation['ledger_id'])) {
                $ledgerIds[] = ['allocations.'.$index.'.ledger_id', $allocation['ledger_id']];
            }

            if (! empty($allocation['group_id'])) {
                $groupIds[] = ['allocations.'.$index.'.group_id', $allocation['group_id']];
            }
        }

        foreach ((array) ($configuration['automatic_entries'] ?? []) as $index => $entry) {
            if (! empty($entry['ledger_id'])) {
                $ledgerIds[] = ['automatic_entries.'.$index.'.ledger_id', $entry['ledger_id']];
            }

            if (! empty($entry['group_id'])) {
                $groupIds[] = ['automatic_entries.'.$index.'.group_id', $entry['group_id']];
            }
        }

        foreach ((array) ($configuration['tax']['components'] ?? []) as $index => $component) {
            if (! empty($component['ledger_id'])) {
                $ledgerIds[] = ['tax.components.'.$index.'.ledger_id', $component['ledger_id']];
            }
        }

        if (! empty($configuration['round_off']['ledger_id'])) {
            $ledgerIds[] = ['round_off.ledger_id', $configuration['round_off']['ledger_id']];
        }

        $knownLedgers = AccountLedger::query()
            ->whereIn('id', array_values(array_unique(array_column($ledgerIds, 1))))
            ->pluck('id')
            ->all();

        foreach ($ledgerIds as [$path, $ledgerId]) {
            if (! in_array($ledgerId, $knownLedgers, true)) {
                $errors[] = $this->error($path, 'Ledger does not exist in this company.');
            }
        }

        $knownGroups = AccountGroup::query()
            ->whereIn('id', array_values(array_unique(array_column($groupIds, 1))))
            ->pluck('id')
            ->all();

        foreach ($groupIds as [$path, $groupId]) {
            if (! in_array($groupId, $knownGroups, true)) {
                $errors[] = $this->error($path, 'Ledger group does not exist in this company.');
            }
        }

        return $errors;
    }

    /**
     * @param  array<string, mixed>  $configuration
     * @return array<int, array{path: string, message: string}>
     */
    private function validateTax(array $configuration): array
    {
        $errors = [];
        $tax = (array) ($configuration['tax'] ?? []);

        if (! in_array($tax['mode'] ?? 'exclusive', ['exclusive', 'inclusive', 'none'], true)) {
            $errors[] = $this->error('tax.mode', 'Tax mode must be exclusive, inclusive or none.');
        }

        $codes = [];

        foreach ((array) ($tax['components'] ?? []) as $index => $component) {
            $code = (string) ($component['code'] ?? '');

            if ($code === '') {
                $errors[] = $this->error('tax.components.'.$index.'.code', 'Tax component needs a code.');
            } elseif (isset($codes[$code])) {
                $errors[] = $this->error('tax.components.'.$index.'.code', 'Duplicate tax component code.');
            }

            $codes[$code] = true;

            if (! isset($component['rate']) || ! is_numeric($component['rate']) || (float) $component['rate'] < 0) {
                $errors[] = $this->error('tax.components.'.$index.'.rate', 'Tax rate must be a non-negative number.');
            }
        }

        return $errors;
    }

    /**
     * @param  array<string, mixed>  $configuration
     * @return array<int, array{path: string, message: string}>
     */
    private function validateRoundOff(array $configuration): array
    {
        $settings = (array) ($configuration['round_off'] ?? []);
        $methods = ['half_up', 'half_even', 'floor', 'ceiling', 'truncate'];

        if (! in_array($settings['method'] ?? 'half_up', $methods, true)) {
            return [$this->error('round_off.method', 'Unsupported rounding method.')];
        }

        if (isset($settings['precision']) && ((int) $settings['precision'] < 0 || (int) $settings['precision'] > 6)) {
            return [$this->error('round_off.precision', 'Rounding precision must be between 0 and 6.')];
        }

        return [];
    }

    /**
     * @param  array<string, mixed>  $configuration
     * @return array<int, array{path: string, message: string}>
     */
    private function validateInventory(array $configuration): array
    {
        $inventory = (array) ($configuration['inventory'] ?? []);
        $errors = [];

        if (! in_array($inventory['effect'] ?? 'none', ['none', 'optional', 'mandatory', 'reference_only'], true)) {
            $errors[] = $this->error('inventory.effect', 'Inventory effect is not supported.');
        }

        if (! in_array($inventory['stock_direction'] ?? 'none', ['none', 'in', 'out', 'transfer', 'adjustment'], true)) {
            $errors[] = $this->error('inventory.stock_direction', 'Stock direction is not supported.');
        }

        if (($inventory['effect'] ?? 'none') === 'mandatory' && empty($inventory['require_warehouse'])) {
            $errors[] = $this->error('inventory.require_warehouse', 'Mandatory inventory needs warehouse selection.');
        }

        return $errors;
    }

    /**
     * @param  array<string, mixed>  $configuration
     * @return array<int, array{path: string, message: string}>
     */
    private function validateAllocations(array $configuration): array
    {
        $errors = [];
        $percentageTotal = '0';
        $hasPercentage = false;

        foreach ((array) ($configuration['allocations'] ?? []) as $index => $allocation) {
            $method = (string) ($allocation['method'] ?? '');

            if (! in_array($method, ['fixed_amount', 'percentage', 'ratio', 'quantity_based', 'proportional', 'manual'], true)) {
                $errors[] = $this->error('allocations.'.$index.'.method', 'Unsupported allocation method.');

                continue;
            }

            if ($method === 'percentage') {
                $hasPercentage = true;
                $percentage = (string) ($allocation['percentage'] ?? '0');

                if (! is_numeric($percentage) || bccomp($percentage, '0', 4) < 0) {
                    $errors[] = $this->error('allocations.'.$index.'.percentage', 'Percentage must be zero or more.');

                    continue;
                }

                $percentageTotal = bcadd($percentageTotal, $percentage, 4);
            }

            if ($method === 'fixed_amount' && ! is_numeric($allocation['amount'] ?? null)) {
                $errors[] = $this->error('allocations.'.$index.'.amount', 'Fixed allocation needs an amount.');
            }
        }

        if ($hasPercentage && bccomp($percentageTotal, '100', 4) > 0) {
            $errors[] = $this->error('allocations', 'Percentage allocations cannot exceed 100%.');
        }

        return $errors;
    }

    /**
     * @param  array<string, mixed>  $configuration
     * @return array<int, array{path: string, message: string}>
     */
    private function validateAutomaticEntries(array $configuration): array
    {
        $errors = [];
        $sources = ['tax', 'taxable', 'gross', 'net', 'freight', 'discount', 'round_off', 'fixed'];

        foreach ((array) ($configuration['automatic_entries'] ?? []) as $index => $entry) {
            if (! in_array($entry['direction'] ?? '', ['debit', 'credit'], true)) {
                $errors[] = $this->error('automatic_entries.'.$index.'.direction', 'Direction must be debit or credit.');
            }

            if (! in_array($entry['amount_source'] ?? '', $sources, true)) {
                $errors[] = $this->error('automatic_entries.'.$index.'.amount_source', 'Unsupported amount source.');
            }
        }

        return $errors;
    }

    /**
     * @param  array<string, mixed>  $configuration
     * @return array<int, array{path: string, message: string}>
     */
    private function validateNumbering(array $configuration): array
    {
        $numbering = (array) ($configuration['numbering'] ?? []);
        $errors = [];
        $methods = (array) config('voucher_configuration.numbering.methods', []);
        $frequencies = (array) config('voucher_configuration.numbering.reset_frequencies', []);
        $stages = (array) config('voucher_configuration.numbering.allocation_stages', []);

        if (! in_array($numbering['method'] ?? 'automatic', $methods, true)) {
            $errors[] = $this->error('numbering.method', 'Unsupported numbering method.');
        }

        if (! in_array($numbering['reset_frequency'] ?? 'financial_year', $frequencies, true)) {
            $errors[] = $this->error('numbering.reset_frequency', 'Unsupported reset frequency.');
        }

        if (! in_array($numbering['allocation_stage'] ?? 'on_save', $stages, true)) {
            $errors[] = $this->error('numbering.allocation_stage', 'Unsupported allocation stage.');
        }

        return $errors;
    }

    /**
     * @return array{path: string, message: string}
     */
    private function error(string $path, string $message): array
    {
        return ['path' => $path, 'message' => $message];
    }
}
