<?php

namespace App\Modules\TenantModules\v1\VoucherConfig\Models;

use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class VoucherNumberingAuditLog extends TenantBaseModel
{
    use HasUuids;

    public $timestamps = false;

    protected $table = 'voucher_numbering_audit_logs';

    protected $fillable = ['allocation_id', 'series_id', 'action', 'user_id', 'details', 'created_at'];

    protected function casts(): array
    {
        return [
            'details' => 'array',
            'created_at' => 'datetime',
        ];
    }
}
