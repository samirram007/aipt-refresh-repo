<?php

namespace App\Modules\TransactionModules\v1\ERP\Models;

use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ERPProduct extends TenantBaseModel
{
    use HasUuids;

    protected $table = 'erp_products';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'tenant_id',
        'company_id',
        'sku',
        'name',
        'unit_price',
        'tax_rate',
        'is_service',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'is_service' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
