<?php

namespace App\Modules\BaseModules\v1\UserRole\Models;

use App\Modules\BaseModules\v1\Role\Models\Role;
use App\Modules\BaseModules\v1\User\Models\UserAccount;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

#[Fillable([
    'user_id',
    'role_id',
])]
#[Hidden([])]
class UserRole extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'user_roles';

    public $timestamps = false; // set true if you have timestamps

    public function user(): BelongsTo
    {
        return $this->belongsTo(UserAccount::class, 'user_id');
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function permissions()
    {
        return $this->role->permissions();
    }

    public function features(): HasManyThrough
    {
        return $this->hasManyThrough(
            'App\Modules\CentralModule\v1\AppModuleFeature\Models\AppModuleFeature',
            'App\Modules\BaseModules\v1\RolePermission\Models\RolePermission',
            'role_id', // Foreign key on RolePermission table...
            'id', // Foreign key on Feature table...
            'role_id', // Local key on UserRole table...
            'app_module_feature_id' // Local key on RolePermission table...
        );
    }
}
