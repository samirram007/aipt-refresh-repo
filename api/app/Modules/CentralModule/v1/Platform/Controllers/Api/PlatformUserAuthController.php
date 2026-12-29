<?php

namespace App\Modules\CentralModule\v1\Platform\Controllers\Api;

use App\Modules\CentralModule\v1\Platform\Models\PlatformUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use PHPOpenSourceSaver\JWTAuth\JWTGuard;

class PlatformUserAuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $admin = PlatformUser::query()->where('email', strtolower((string) $data['email']))->first();

        if (! $admin || ! Hash::check((string) $data['password'], $admin->password)) {
            return response()->json([
                'status' => false,
                'code' => 401,
                'message' => 'Invalid platform admin credentials.',
            ], 401);
        }

        if (! $admin->is_active) {
            return response()->json([
                'status' => false,
                'code' => 403,
                'message' => 'This platform admin account is inactive.',
            ], 403);
        }

        $token = Auth::guard('platform')->login($admin);

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Platform admin logged in successfully',
            'token' => $token,
            'admin' => $this->payload($admin),
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        /** @var PlatformUser|null $admin */
        $admin = Auth::guard('platform')->user();

        if (! $admin) {
            return response()->json([
                'status' => false,
                'code' => 401,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Platform admin fetched successfully',
            'admin' => $this->payload($admin),
        ]);
    }

    public function refresh(Request $request): JsonResponse
    {
        /** @var JWTGuard $guard */
        $guard = Auth::guard('platform');
        $token = $guard->refresh();

        if ($token === '') {
            return response()->json([
                'status' => false,
                'code' => 401,
                'message' => 'Unable to refresh token',
            ], 401);
        }

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Token refreshed successfully',
            'token' => $token,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::guard('platform')->logout();

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Platform admin logged out successfully',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(PlatformUser $admin): array
    {
        return [
            'id' => $admin->id,
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => $admin->role ?? 'admin',
            'isActive' => (bool) $admin->is_active,
            'emailVerifiedAt' => $admin->email_verified_at?->toISOString(),
            'createdAt' => $admin->created_at?->toISOString(),
            'updatedAt' => $admin->updated_at?->toISOString(),
        ];
    }
}
