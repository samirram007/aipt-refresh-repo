<?php

namespace App\Modules\BaseModules\v1\User\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Modules\CentralModule\v1\Company\Models\Company;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

#[Fillable(['name', 'email', 'password', 'role', 'domain', 'avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasUuids, Notifiable;

    protected $connection = 'central';

    protected $table = 'tenants';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Resolve the tenant (company) for this user via the stored domain.
     */
    public function tenant(): HasOne
    {
        return $this->hasOne(Company::class, 'tenant_id', 'id')->oldest('created_at');
    }

    /**
     * Convenience accessor for the tenant id.
     */
    public function getTenantIdAttribute(): ?string
    {
        return $this->tenant?->id;
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [
            'org_id' => $this->tenantId,
            'role' => $this->role,
            'domain' => $this->domain,
        ];
    }
}
