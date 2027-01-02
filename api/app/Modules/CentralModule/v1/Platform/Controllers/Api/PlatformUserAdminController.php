<?php

namespace App\Modules\CentralModule\v1\Platform\Controllers\Api;

use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\Platform\Facades\PlatformUserFacade;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PlatformUserAdminController extends Controller
{
    public function index(): SuccessResource
    {
        $admins = PlatformUserFacade::admins();

        return new SuccessResource($admins, 'Platform admins fetched successfully', 200);
    }

    public function store(Request $request): SuccessResource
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

        $admin = PlatformUserFacade::createAdmin($data);

        return new SuccessResource($admin, 'Platform admin created successfully', 201);
    }

    public function update(Request $request, string $adminId): SuccessResource
    {
        $this->assertCanManage();

        $admin = PlatformUserFacade::findAdmin($adminId);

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
            abort(422, 'You cannot deactivate your own account.');
        }

        if ($currentAdminId === $admin->id && array_key_exists('role', $data) && $data['role'] !== 'admin') {
            abort(422, 'You cannot change your own admin role.');
        }

        return new SuccessResource(PlatformUserFacade::updateAdmin((string) $admin->id, $data), 'Platform admin updated successfully', 200);
    }

    public function destroy(string $adminId): SuccessResource
    {
        $this->assertCanManage();

        $admin = PlatformUserFacade::findAdmin($adminId);

        if (! $admin) {
            abort(404, 'Platform user not found.');
        }

        if (Auth::guard('platform')->id() === $admin->id) {
            abort(422, 'You cannot delete your own account.');
        }

        PlatformUserFacade::deleteAdmin((string) $admin->id);

        return new SuccessResource(null, 'Platform user deleted successfully', 200);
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
