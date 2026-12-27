<?php

namespace App\Modules\CentralModule\v1\Platform\Controllers\Api;

use App\Modules\CentralModule\v1\Platform\Models\PlatformUser;
use App\Modules\CentralModule\v1\Platform\Services\PlatformUserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PlatformUserAdminController extends Controller
{
    public function __construct(private PlatformUserService $service) {}

    public function index(): JsonResponse
    {
        $admins = PlatformUser::query()
            ->orderBy('name')
            ->get()
            ->map(fn (PlatformUser $admin) => $this->service->adminPayload($admin))
            ->values()
            ->all();

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Platform admins fetched successfully',
            'data' => $admins,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $this->assertCanManage();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('central.platform_users', 'email')],
            'role' => ['sometimes', 'string', 'in:admin,developer,maintainer'],
            'password' => ['required', 'string', 'min:8'],
            'isActive' => ['nullable', 'boolean'],
        ]);

        $actorRole = (string) (Auth::guard('platform')->user()?->role ?? 'admin');

        if ($actorRole === 'developer' && ($data['role'] ?? 'admin') === 'admin') {
            abort(403, 'Only a platform admin can assign the admin role.');
        }

        $admin = PlatformUser::query()->create([
            'name' => $data['name'],
            'email' => strtolower((string) $data['email']),
            'role' => $data['role'] ?? 'admin',
            'password' => $data['password'],
            'is_active' => (bool) ($data['isActive'] ?? true),
            'email_verified_at' => now(),
        ]);

        return response()->json([
            'status' => true,
            'code' => 201,
            'message' => 'Platform admin created successfully',
            'data' => $this->service->adminPayload($admin),
        ], 201);
    }

    public function update(Request $request, string $adminId): JsonResponse
    {
        $this->assertCanManage();

        $admin = PlatformUser::query()->find($adminId);

        if (! $admin) {
            abort(404, 'Platform admin not found.');
        }

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('central.platform_users', 'email')->ignore($admin->id),
            ],
            'role' => ['sometimes', 'string', 'in:admin,developer,maintainer'],
            'password' => ['sometimes', 'nullable', 'string', 'min:8'],
            'isActive' => ['sometimes', 'boolean'],
        ]);

        $actorRole = (string) (Auth::guard('platform')->user()?->role ?? 'admin');

        if ($actorRole === 'developer' && $admin->role === 'admin') {
            abort(403, 'A developer cannot change a platform admin account.');
        }

        if ($actorRole === 'developer' && ($data['role'] ?? null) === 'admin') {
            abort(403, 'Only a platform admin can assign the admin role.');
        }

        $currentAdminId = Auth::guard('platform')->id();

        if ($currentAdminId === $admin->id && array_key_exists('isActive', $data) && ! $data['isActive']) {
            return response()->json([
                'status' => false,
                'code' => 422,
                'message' => 'You cannot deactivate your own account.',
            ], 422);
        }

        if ($currentAdminId === $admin->id && array_key_exists('role', $data) && $data['role'] !== 'admin') {
            return response()->json([
                'status' => false,
                'code' => 422,
                'message' => 'You cannot change your own admin role.',
            ], 422);
        }

        if (array_key_exists('name', $data)) {
            $admin->name = $data['name'];
        }

        if (array_key_exists('email', $data)) {
            $admin->email = strtolower((string) $data['email']);
        }

        if (array_key_exists('role', $data)) {
            $admin->role = $data['role'];
        }

        if (array_key_exists('password', $data) && is_string($data['password']) && $data['password'] !== '') {
            $admin->password = $data['password'];
        }

        if (array_key_exists('isActive', $data)) {
            $admin->is_active = (bool) $data['isActive'];
        }

        $admin->save();

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Platform admin updated successfully',
            'data' => $this->service->adminPayload($admin->fresh()),
        ]);
    }

    public function destroy(string $adminId): JsonResponse
    {
        $this->assertCanManage();

        $admin = PlatformUser::query()->find($adminId);

        if (! $admin) {
            abort(404, 'Platform user not found.');
        }

        if (Auth::guard('platform')->id() === $admin->id) {
            return response()->json([
                'status' => false,
                'code' => 422,
                'message' => 'You cannot delete your own account.',
            ], 422);
        }

        $admin->delete();

        return response()->json([
            'status' => true,
            'code' => 204,
            'message' => 'Platform user deleted successfully',
            'data' => null,
        ]);
    }

    /**
     * Platform users are the SaaS staff: admin, developer or maintainer.
     * Only an admin or developer can create or change platform users.
     */
    private function assertCanManage(): void
    {
        $actor = Auth::guard('platform')->user();

        if (! in_array((string) ($actor?->role ?? 'admin'), ['admin', 'developer'], true)) {
            abort(403, 'Only a platform admin or developer can manage platform users.');
        }
    }
}
