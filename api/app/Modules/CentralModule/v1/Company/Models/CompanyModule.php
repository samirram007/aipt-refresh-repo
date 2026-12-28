<?php

namespace App\Modules\CentralModule\v1\Company\Models;

use App\Support\CentralBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Company-level application activation. A tenant can enable ERP and other modules, and
 * each company can then turn a module on or off for itself.
 */
#[Fillable([
    'company_id',
    'module',
    'is_enabled',
])]
class CompanyModule extends CentralBaseModel
{
    use HasUuids;

    protected $table = 'company_modules';

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(PlatformCompany::class, 'company_id');
    }
}
