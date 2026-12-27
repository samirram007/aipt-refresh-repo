<?php

namespace App\Modules\CentralModule\v1\Platform\Models;

use App\Support\CentralBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

#[Fillable(['company_id', 'module', 'is_enabled'])]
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
}
