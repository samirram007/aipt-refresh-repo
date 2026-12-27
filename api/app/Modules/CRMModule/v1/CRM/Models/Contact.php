<?php

namespace App\Modules\CRMModule\v1\CRM\Models;

use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['first_name', 'last_name', 'email', 'phone', 'company', 'type', 'address', 'city', 'state', 'zip_code', 'country', 'notes'])]
#[Hidden([])]
class Contact extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public const TYPES = [
        'customer' => 'Customer',
        'vendor' => 'Vendor',
        'both' => 'Both',
    ];

}
