<?php

namespace App\Modules\CentralModule\v1\Tenant\Models;

use App\Modules\CentralModule\v1\Company\Models\Company;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

#[Fillable(['name', 'email', 'password', 'role', 'domain'])]
#[Hidden(['password', 'remember_token'])]
class Tenant extends Authenticatable implements JWTSubject
{
    use HasFactory, HasUuids, Notifiable;

    protected $connection = 'central';

    protected $table = 'tenants';

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function companies(): HasMany
    {
        return $this->hasMany(Company::class, 'tenant_id', 'id');
    }

    public function tenantModules(): HasMany
    {
        return $this->hasMany(TenantModule::class, 'tenant_id', 'id');
    }

    public function getTenantIdAttribute(): ?string
    {
        return Company::query()
            ->where('tenant_id', $this->getKey())
            ->value('id');
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [
            'role' => $this->role,
        ];
    }
}
