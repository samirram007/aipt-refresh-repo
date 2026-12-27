<?php

namespace App\Modules\TenantModules\v1\VoucherConfig\Models;

use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class VoucherConfigurationAuditLog extends TenantBaseModel
{
    use HasUuids;

    public $timestamps = false;

    protected $table = 'voucher_configuration_audit_logs';

    protected $fillable = ['voucher_class_id', 'version_id', 'action', 'user_id', 'changes', 'created_at'];

    protected function casts(): array
    {
        return [
            'changes' => 'array',
            'created_at' => 'datetime',
        ];
    }
}
