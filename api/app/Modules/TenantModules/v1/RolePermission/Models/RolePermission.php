<?php

namespace App\Modules\TenantModules\v1\RolePermission\Models;

use App\Modules\CentralModule\v1\AppModuleFeature\Models\AppModuleFeature;
use App\Modules\TenantModules\v1\Role\Models\Role;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['role_id', 'app_module_feature_id', 'is_allowed'])]
#[Hidden([])]
class RolePermission extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'role_permissions';

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'is_allowed' => 'boolean',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function feature(): BelongsTo
    {
        return $this->belongsTo(AppModuleFeature::class, 'app_module_feature_id');
    }
}
