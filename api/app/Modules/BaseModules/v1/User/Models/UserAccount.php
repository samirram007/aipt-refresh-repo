<?php

namespace App\Modules\BaseModules\v1\User\Models;

use App\Modules\BaseModules\v1\FiscalYear\Models\FiscalYear;
use App\Modules\BaseModules\v1\Role\Models\Role;
use App\Modules\BaseModules\v1\UserFiscalYear\Models\UserFiscalYear;
use App\Modules\BaseModules\v1\UserRole\Models\UserRole;
use Database\Factories\UserAccountFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

#[Fillable([
    'name',
    'email',
    'username',
    'user_type',
    'password',
    'status',
])]
#[Hidden([
    'password',
    'remember_token',
])]
class UserAccount extends Authenticatable implements JWTSubject
{
    protected $table = 'users';

    protected $connection = 'tenant';

    /** @use HasFactory<UserAccountFactory> */
    use HasFactory, HasUuids, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function user_fiscal_year(): HasOne
    {
        return $this->hasOne(UserFiscalYear::class, 'user_id', 'id');
    }

    public function current_fiscal_year(): ?UserFiscalYear
    {
        return $this->user_fiscal_year()->first();
    }

    public function fiscal_years(): BelongsToMany
    {
        return $this->belongsToMany(
            FiscalYear::class,
            'user_fiscal_years',
            'user_id',
            'fiscal_year_id'
        );
    }

    public function user_roles(): HasMany
    {
        return $this->hasMany(UserRole::class, 'user_id', 'id');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles', 'user_id', 'role_id');
    }

    // Helper: Check if user has a specific role
    public function hasRole(string $roleName): bool
    {
        return $this->roles->contains('name', $roleName);
    }

    // Helper: Assign a role to the user
    public function assignRole($role): void
    {
        $roleId = $role instanceof Role ? $role->id : Role::where('name', $role)->value('id');
        if ($roleId) {
            $this->roles()->syncWithoutDetaching([$roleId]);
        }
    }

    public function userable()
    {
        return $this->morphTo();
    }

    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [];
    }
}
