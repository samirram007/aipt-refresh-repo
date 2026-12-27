<?php

namespace App\Modules\TenantModules\v1\VoucherConfig\Services;

use App\Modules\TenantModules\v1\VoucherConfig\Models\VoucherClass;
use App\Modules\TenantModules\v1\VoucherConfig\Models\VoucherClassVersion;
use App\Modules\TenantModules\v1\VoucherConfig\Models\VoucherTypeOverride;
use App\Modules\TenantModules\v1\VoucherType\Models\VoucherType;

/**
 * Builds the effective voucher configuration from the system template, the
 * company voucher-type override and the voucher-class configuration.
 *
 * Only paths listed in config('voucher_configuration.class_override_allowed')
 * can be overridden. Locked accounting invariants are always kept from the
 * system template.
 */
class VoucherConfigurationResolver
{
    public function __construct(private VoucherComponentRegistry $components) {}

    /**
     * @param  array<string, mixed>|null  $voucherOverrides
     * @return array<string, mixed>
     */
    public function resolve(
        VoucherType $voucherType,
        ?VoucherClass $voucherClass = null,
        ?string $companyId = null,
        ?array $voucherOverrides = null,
        bool $useDraft = false,
        bool $normalize = true,
    ): array {
        $configuration = $this->defaultConfiguration();

        $override = VoucherTypeOverride::query()
            ->where('voucher_type_id', $voucherType->id)
            ->when($companyId, fn ($query) => $query->where('company_id', $companyId))
            ->where('status', 'active')
            ->first();

        if ($override && is_array($override->settings)) {
            $configuration = $this->applyOverrides($configuration, $override->settings);
        }

        $version = null;

        if ($voucherClass) {
            $version = $this->versionFor($voucherClass, $useDraft);

            if ($version) {
                $configuration = $this->applyOverrides($configuration, (array) $version->configuration);
            }
        }

        if ($voucherOverrides) {
            $configuration = $this->applyOverrides($configuration, $this->allowedVoucherOverrides($voucherOverrides));
        }

        if ($normalize) {
            $configuration = $this->normalize($configuration);
        }

        return [
            'configuration' => $configuration,
            'meta' => [
                'voucher_type_id' => $voucherType->id,
                'voucher_class_id' => $voucherClass?->id,
                'voucher_class_version_id' => $version?->id,
                'voucher_class_version' => $version?->version,
                'version_status' => $version?->status,
                'type_override_id' => $override?->id,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function defaultConfiguration(): array
    {
        return (array) config('voucher_configuration.default_configuration', []);
    }

    public function versionFor(VoucherClass $voucherClass, bool $useDraft = false): ?VoucherClassVersion
    {
        if ($useDraft) {
            return VoucherClassVersion::query()
                ->where('voucher_class_id', $voucherClass->id)
                ->whereIn('status', [
                    VoucherClassVersion::STATUS_DRAFT,
                    VoucherClassVersion::STATUS_VALIDATED,
                    VoucherClassVersion::STATUS_PUBLISHED,
                ])
                ->orderByDesc('version')
                ->first();
        }

        return VoucherClassVersion::query()
            ->where('voucher_class_id', $voucherClass->id)
            ->where('status', VoucherClassVersion::STATUS_PUBLISHED)
            ->orderByDesc('version')
            ->first();
    }

    /**
     * @param  array<string, mixed>  $configuration
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function applyOverrides(array $configuration, array $overrides): array
    {
        $allowed = (array) config('voucher_configuration.class_override_allowed', []);
        $locked = (array) config('voucher_configuration.locked_paths', []);

        foreach ($overrides as $path => $value) {
            $allowedPath = collect($allowed)->contains(fn (string $allowedPath) => $this->pathMatches($allowedPath, $path));

            if (! $allowedPath || in_array($path, $locked, true) || $this->isLocked($path, $locked)) {
                continue;
            }

            data_set($configuration, $path, $value);
        }

        return $configuration;
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function allowedVoucherOverrides(array $overrides): array
    {
        $allowed = (array) config('voucher_configuration.voucher_override_allowed', []);

        return array_intersect_key($overrides, array_flip($allowed));
    }

    private function pathMatches(string $allowedPath, string $candidate): bool
    {
        return $allowedPath === $candidate || str_starts_with($candidate, $allowedPath.'.');
    }

    /**
     * @param  array<int, string>  $locked
     */
    private function isLocked(string $path, array $locked): bool
    {
        foreach ($locked as $lockedPath) {
            if ($path === $lockedPath || str_starts_with($path, $lockedPath.'.')) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<string, mixed>  $configuration
     * @return array<string, mixed>
     */
    private function normalize(array $configuration): array
    {
        $entries = (array) ($configuration['entry_screen']['components'] ?? []);
        $normalized = [];

        foreach ($entries as $entry) {
            if (! is_array($entry)) {
                continue;
            }

            $key = (string) ($entry['component_key'] ?? '');

            if (! $this->components->has($key)) {
                continue;
            }

            $definition = $this->components->get($key);

            $normalized[] = array_merge([
                'component_key' => $key,
                'enabled' => true,
                'visibility' => 'visible',
                'required' => false,
                'readonly' => false,
                'position' => 100,
                'label' => null,
                'placeholder' => null,
                'default_value' => null,
                'settings' => [],
                'conditions' => [],
            ], $entry, [
                'settings' => array_replace(
                    (array) $definition['default_settings'],
                    (array) ($entry['settings'] ?? []),
                ),
            ]);
        }

        usort($normalized, fn (array $a, array $b) => ((int) $a['position']) <=> ((int) $b['position']));

        $configuration['entry_screen']['components'] = $normalized;

        return $configuration;
    }
}
