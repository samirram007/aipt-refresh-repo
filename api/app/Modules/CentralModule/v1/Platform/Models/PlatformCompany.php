<?php

namespace App\Modules\CentralModule\v1\Platform\Models;

use App\Support\CentralBaseModel;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\FiscalYearRegistry;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A company inside a tenant tenant. Each company has its own database
 * connection and its own fiscal-year schemas.
 */
#[Fillable([ 
    'name',
    'code',
    'subdomain',
    'domain',
    'currency_id',
    'is_active',
])]
class PlatformCompany extends CentralBaseModel
{
    use HasUuids;

    protected $table = 'platform_companies';

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    
}
