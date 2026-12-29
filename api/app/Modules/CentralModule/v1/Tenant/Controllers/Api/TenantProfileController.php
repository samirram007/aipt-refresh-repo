<?php

namespace App\Modules\CentralModule\v1\Tenant\Controllers\Api;

use App\Modules\BaseModules\v1\User\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class TenantProfileController extends Controller
{
    public function updateDomain(Request $request): JsonResponse
    {
        $data = $request->validate([
            'domain' => ['required', 'string', 'max:255'],
        ]);

        /** @var User|null $user */
        $user = Auth::guard('jwt')->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $domain = strtolower(trim((string) $data['domain']));

        $exists = User::query()
            ->where('domain', $domain)
            ->where('id', '!=', $user->getKey())
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'The domain has already been taken.',
                'errors' => ['domain' => ['The domain has already been taken.']],
            ], 422);
        }

        User::query()->where('id', $user->getKey())->update(['domain' => $domain]);
        $user->domain = $domain;

        return response()->json([
            'domain' => $user->domain,
            'message' => 'Tenant domain saved.',
        ]);
    }
}
