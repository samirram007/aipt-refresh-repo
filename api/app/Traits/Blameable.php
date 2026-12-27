<?php

namespace App\Traits;

use App\Modules\TenantModules\v1\User\Models\UserAccount;
use Illuminate\Support\Facades\Auth;

trait Blameable
{
    public static function bootBlameable()
    {
        static::creating(function ($model) {
            if (Auth::check()) {
                $model->created_by = Auth::id();
                $model->updated_by = Auth::id();
            }
        });

        static::updating(function ($model) {
            if (Auth::check()) {
                $model->updated_by = Auth::id();
            }
        });
    }

    // Optional relationships for user details
    public function creator()
    {
        return $this->belongsTo(UserAccount::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(UserAccount::class, 'updated_by');
    }
}
