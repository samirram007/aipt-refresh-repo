<?php

namespace App\Modules\TenantModules\v1\Role\Models;

use App\Modules\TenantModules\v1\RolePermission\Models\RolePermission;
use App\Modules\TenantModules\v1\User\Models\User;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'code', 'status'])]
#[Hidden([])]
class Role extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'roles';

    protected function casts(): array
    {
        return [];
    }

    public $timestamps = false;

    // Many-to-many relationship with users
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_roles', 'role_id', 'user_id');
    }

    public function permissions(): HasMany
    {
        return $this->hasMany(RolePermission::class, 'role_id');
    }

    // Helper: check if role has permission for a feature
    public function canAccess(string $featureCode): bool
    {
        return $this->permissions()
            ->whereHas('feature', fn ($q) => $q->where('code', $featureCode))
            ->where('is_allowed', true)
            ->exists();
    }
}
