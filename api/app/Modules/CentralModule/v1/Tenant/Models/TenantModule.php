<?php

namespace App\Modules\CentralModule\v1\Tenant\Models;

use App\Support\CentralBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Tenant-level application activation. A tenant can enable ERP and other modules, and
 * each company can then turn a module on or off for itself.
 * If Tenant is_enabled is set to false, the module is disabled for the tenant as a whole.
 * But if Tenant is_enabled is set to true, the module is enabled for the tenant as a whole,
 * and each company can then turn it on or off for itself.
 */
#[Fillable(['tenant_id', 'module', 'is_enabled'])]
class TenantModule extends CentralBaseModel
{
    use HasUuids;

    protected $table = 'tenant_modules';

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
        ];
    }

    public function isEnabled(): bool
    {
        return (bool) $this->is_enabled;
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }
}
