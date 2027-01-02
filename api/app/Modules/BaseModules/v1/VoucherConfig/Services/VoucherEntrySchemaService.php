<?php

namespace App\Modules\BaseModules\v1\VoucherConfig\Services;

use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherClass;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherNumberingPolicy;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherNumberingSeries;
use App\Modules\BaseModules\v1\VoucherType\Models\VoucherType;

/**
 * Returns everything the entry screen needs: the resolved configuration, the
 * approved component metadata, eligible ledgers and numbering options.
 */
class VoucherEntrySchemaService
{
    public function __construct(
        private VoucherConfigurationResolver $resolver,
        private VoucherComponentRegistry $components,
        private LedgerEligibilityService $ledgers,
        private VoucherClassService $classes,
        private VoucherNumberingService $numbering,
    ) {}

    /**
     * @param  array<string, mixed>  $context
     * @return array<string, mixed>
     */
    public function build(
        VoucherType $voucherType,
        ?VoucherClass $voucherClass,
        ?string $companyId = null,
        array $context = [],
        bool $useDraft = false,
    ): array {
        $voucherClass ??= $this->classes->defaultClassFor($voucherType, $companyId);

        $resolved = $this->resolver->resolve($voucherType, $voucherClass, $companyId, null, $useDraft);
        $configuration = (array) $resolved['configuration'];

        $components = [];

        foreach ((array) ($configuration['entry_screen']['components'] ?? []) as $component) {
            $key = (string) $component['component_key'];
            $components[] = array_merge($this->components->metadata($key), [
                'enabled' => (bool) ($component['enabled'] ?? true),
                'visibility' => $component['visibility'] ?? 'visible',
                'required' => (bool) ($component['required'] ?? false),
                'readonly' => (bool) ($component['readonly'] ?? false),
                'position' => (int) ($component['position'] ?? 100),
                'label' => $component['label'] ?? $this->components->get($key)['label'],
                'placeholder' => $component['placeholder'] ?? null,
                'default_value' => $component['default_value'] ?? null,
                'settings' => (array) ($component['settings'] ?? []),
                'conditions' => (array) ($component['conditions'] ?? []),
            ]);
        }

        $numbering = null;

        if ($voucherClass) {
            $policy = VoucherNumberingPolicy::query()->where('voucher_class_id', $voucherClass->id)->first();
            $series = VoucherNumberingSeries::query()
                ->where('voucher_class_id', $voucherClass->id)
                ->where('status', 'active')
                ->orderBy('priority')
                ->get();

            $resolvedSeries = null;
            $preview = null;

            try {
                $resolvedSeries = $this->numbering->resolveSeries($voucherClass, $context);
                $preview = $this->numbering->preview($resolvedSeries, $context);
            } catch (\Throwable) {
                // Context may not include a branch or fiscal year yet. The
                // entry screen shows the configured series without a preview.
            }

            $numbering = [
                'policy' => $policy?->only([
                    'numbering_method', 'reset_frequency', 'allow_manual_override',
                    'allow_backdated_entry', 'allocation_stage', 'gap_policy',
                    'duplicate_policy', 'numbering_scope', 'default_series_id', 'status',
                ]),
                'series' => $series->map(fn (VoucherNumberingSeries $row) => $row->only([
                    'id', 'series_code', 'prefix', 'suffix', 'starting_number', 'minimum_digits',
                    'reset_frequency', 'branch_id', 'fiscal_year_id', 'priority', 'is_default', 'status',
                ]))->values()->all(),
                'resolved_series_id' => $resolvedSeries?->id,
                'preview' => $preview,
                'preview_only' => true,
            ];
        }

        return [
            'voucher_type' => [
                'id' => $voucherType->id,
                'name' => $voucherType->name,
                'code' => $voucherType->code,
                'origin' => $voucherType->origin,
                'classification_group_id' => $voucherType->classification_group_id,
                'capabilities' => $voucherType->capabilities,
            ],
            'voucher_class' => $voucherClass ? [
                'id' => $voucherClass->id,
                'name' => $voucherClass->name,
                'code' => $voucherClass->code,
                'is_default' => $voucherClass->is_default,
                'capabilities' => $voucherClass->capabilities,
            ] : null,
            'classes' => VoucherClass::query()
                ->where('voucher_type_id', $voucherType->id)
                ->when($companyId, fn ($query) => $query->where('company_id', $companyId))
                ->where('status', 'active')
                ->orderByDesc('is_default')
                ->orderBy('name')
                ->get()
                ->map(fn (VoucherClass $class) => $class->only(['id', 'name', 'code', 'is_default', 'capabilities']))
                ->values()
                ->all(),
            'configuration' => $configuration,
            'components' => $components,
            'ledgers' => $this->ledgers->allowedLedgers($configuration)
                ->map(fn ($ledger) => [
                    'id' => $ledger->id,
                    'name' => $ledger->name,
                    'code' => $ledger->code,
                    'account_group_id' => $ledger->account_group_id,
                    'ledgerable_type' => $ledger->ledgerable_type,
                    'ledgerable_id' => $ledger->ledgerable_id,
                    'is_party' => $ledger->isPartyLedger(),
                ])
                ->values()
                ->all(),
            'numbering' => $numbering,
            'meta' => $resolved['meta'],
        ];
    }
}
