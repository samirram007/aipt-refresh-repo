<?php

namespace App\Modules\CentralModule\v1\Platform\Models;

use App\Modules\CentralModule\v1\Company\Models\Company;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

#[Fillable(['name', 'email', 'password', 'company_id', 'role'])]
#[Hidden(['password', 'remember_token'])]
class TenantUser extends Authenticatable implements JWTSubject
{
    use HasFactory, HasUuids, Notifiable;

    protected $connection = 'central';

    protected $table = 'tenant_users';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'company_id' => 'string',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [
            'org_id' => $this->company_id,
            'role' => $this->role,
        ];
    }
}
