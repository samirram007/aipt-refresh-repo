<?php

namespace App\Modules\CentralModule\v1\Platform\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

#[Fillable([
    'name',
    'email',
    'role',
    'password',
    'is_active',
    'email_verified_at',
])]
#[Hidden([
    'password',
    'remember_token',
])]
class PlatformUser extends Authenticatable implements JWTSubject
{
    use HasUuids, Notifiable;

    protected $connection = 'central';

    protected $table = 'platform_users';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [
            'scope' => 'platform',
            'user_type' => 'platform_user',
            'role' => $this->role ?? 'admin',
        ];
    }
}
