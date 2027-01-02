<?php

namespace App\Modules\CentralModule\v1\Platform\Controllers\Api;

use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\Platform\Facades\PlatformUserFacade;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use PHPOpenSourceSaver\JWTAuth\JWTGuard;

class PlatformUserAuthController extends Controller
{
    public function login(Request $request): SuccessResource
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $admin = PlatformUserFacade::findByEmail((string) $data['email']);

        if (! $admin || ! Hash::check((string) $data['password'], $admin->password)) {
            abort(401, 'Invalid platform admin credentials.');
        }

        if (! $admin->is_active) {
            abort(403, 'This platform admin account is inactive.');
        }

        $token = Auth::guard('platform')->login($admin);

        return (new SuccessResource(null, 'Platform admin logged in successfully', 200))
            ->additional([
                'token' => $token,
                'admin' => PlatformUserFacade::adminPayload($admin),
            ]);
    }

    public function me(Request $request): SuccessResource
    {
        $admin = Auth::guard('platform')->user();

        if (! $admin) {
            abort(401, 'Unauthenticated.');
        }

        return (new SuccessResource(null, 'Platform admin fetched successfully', 200))
            ->additional(['admin' => PlatformUserFacade::adminPayload($admin)]);
    }

    public function refresh(Request $request): SuccessResource
    {
        /** @var JWTGuard $guard */
        $guard = Auth::guard('platform');
        $token = $guard->refresh();

        if ($token === '') {
            abort(401, 'Unable to refresh token');
        }

        return (new SuccessResource(null, 'Token refreshed successfully', 200))
            ->additional(['token' => $token]);
    }

    public function logout(Request $request): SuccessResource
    {
        Auth::guard('platform')->logout();

        return new SuccessResource(null, 'Platform admin logged out successfully', 200);
    }
}
