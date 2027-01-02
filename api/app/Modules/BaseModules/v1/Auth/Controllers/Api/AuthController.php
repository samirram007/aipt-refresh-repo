<?php

namespace App\Modules\BaseModules\v1\Auth\Controllers\Api;

use App\Modules\BaseModules\v1\Auth\Facades\AuthFacade;
use App\Modules\BaseModules\v1\Auth\Requests\UserLoginRequest;
use App\Modules\BaseModules\v1\Auth\Requests\UserRegistrationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AuthController extends Controller
{
    public function login(UserLoginRequest $request): JsonResponse
    {
        return $this->jsonResult(AuthFacade::login($request->validated()));
    }

    public function register(UserRegistrationRequest $request): JsonResponse
    {
        return $this->jsonResult(AuthFacade::register($request->validated()));
    }

    public function logout(Request $request): JsonResponse
    {
        $loggedOut = AuthFacade::logout();

        return response()->json([
            'status' => $loggedOut,
            'code' => $loggedOut ? 200 : 401,
            'message' => $loggedOut ? 'Logged out successfully' : 'Unable to log out',
        ], $loggedOut ? 200 : 401);
    }

    public function refresh(Request $request): JsonResponse
    {
        $token = AuthFacade::refreshToken();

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
            'data' => ['token' => $token],
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return $this->jsonResult(AuthFacade::me());
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $user = auth('jwt')->user();

        if (! $user) {
            return response()->json([
                'status' => false,
                'code' => 401,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        if (AuthFacade::emailTaken((string) $data['email'], (string) $user->getAuthIdentifier())) {
            return response()->json([
                'status' => false,
                'code' => 422,
                'message' => 'The email has already been taken.',
                'errors' => ['email' => ['The email has already been taken.']],
            ], 422);
        }

        return $this->jsonResult(AuthFacade::updateProfile($data));
    }

    public function uploadAvatar(Request $request): JsonResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
        ]);

        return $this->jsonResult(AuthFacade::updateAvatar($request->file('avatar')));
    }

    public function removeAvatar(): JsonResponse
    {
        return $this->jsonResult(AuthFacade::removeAvatar());
    }

    public function avatar(string $userId)
    {
        $file = AuthFacade::avatarFile($userId);

        return response($file['contents'])
            ->header('Content-Type', $file['mimeType']);
    }

    public function changePassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        return $this->jsonResult(AuthFacade::changePassword($data['current_password'], $data['new_password']));
    }

    private function jsonResult(array $result): JsonResponse
    {
        $status = (int) ($result['status'] ?? 200);

        if (isset($result['error'])) {
            $error = $result['error'];
            $message = is_array($error) && isset($error['message'])
                ? (string) $error['message']
                : ($status === 422 ? 'Validation failed' : 'Request failed');

            $errors = is_array($error) && isset($error['message']) && count($error) === 1 ? null : $error;

            $payload = [
                'status' => false,
                'code' => $status,
                'message' => $message,
            ];

            if ($errors !== null) {
                $payload['errors'] = $errors;
            }

            return response()->json($payload, $status);
        }

        unset($result['status']);

        return response()->json($result, $status);
    }
}
