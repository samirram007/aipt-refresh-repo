<?php

namespace App\Modules\CentralModule\v1\Platform\Models;

use App\Modules\CentralModule\v1\Currency\Models\Currency;
use App\Support\CentralBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A platform-level company record. It is separate from tenant companies
 * (the Company model) and has no link to tenants or tenant companies.
 */
#[Fillable([
    'name',
    'code',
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

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }
}
