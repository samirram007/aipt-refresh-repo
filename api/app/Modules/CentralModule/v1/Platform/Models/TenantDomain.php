<?php

namespace App\Modules\CentralModule\v1\Platform\Models;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use App\Support\CentralBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'tenant_id',
    'company_id',
    'domain',
    'is_primary',
    'status',
    'verified_at',
])]
class TenantDomain extends CentralBaseModel
{
    use HasUuids;

    protected $table = 'tenant_domains';

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'verified_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'tenant_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(PlatformCompany::class, 'company_id');
    }
}
