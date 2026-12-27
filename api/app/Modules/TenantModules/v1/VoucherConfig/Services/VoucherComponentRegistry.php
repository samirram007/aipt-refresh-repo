<?php

namespace App\Modules\TenantModules\v1\VoucherConfig\Services;

use InvalidArgumentException;

/**
 * The approved component registry. Only components listed here can be
 * rendered by a voucher entry screen. Configuration can never add a new
 * component type at runtime.
 */
class VoucherComponentRegistry
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public function all(): array
    {
        return (array) config('voucher_configuration.components', []);
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->all());
    }

    /**
     * @return array<string, mixed>
     */
    public function get(string $key): array
    {
        if (! $this->has($key)) {
            throw new InvalidArgumentException("Unknown voucher component [{$key}].");
        }

        return $this->all()[$key];
    }

    public function assertSupported(string $key): void
    {
        $this->get($key);
    }

    /**
     * @return array<string, mixed>
     */
    public function metadata(string $key): array
    {
        $definition = $this->get($key);

        return [
            'component_key' => $key,
            'label' => $definition['label'],
            'data_type' => $definition['data_type'],
            'modes' => $definition['modes'],
            'capabilities' => $definition['capabilities'],
            'multiple' => $definition['multiple'],
            'conditional_visibility' => $definition['conditional_visibility'],
            'default_settings' => $definition['default_settings'],
        ];
    }
}
