<?php

namespace App\Modules\BaseModules\v1\Auth\Controllers\Api;

use App\Modules\BaseModules\v1\Auth\DTOs\LoginDTO;
use App\Modules\BaseModules\v1\Auth\DTOs\RegisterDTO;
use App\Modules\BaseModules\v1\Auth\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AuthController extends Controller
{
    protected $service;

    public function __construct(AuthService $service)
    {
        $this->service = $service;
    }

    public function login(Request $request): JsonResponse
    {
        $dto = new LoginDTO($request->only('email', 'password'));

        return $this->jsonResult($this->service->login($dto));
    }

    public function register(Request $request): JsonResponse
    {
        $dto = new RegisterDTO($request->all());

        return $this->jsonResult($this->service->register($dto));
    }

    public function logout(Request $request): JsonResponse
    {
        $loggedOut = $this->service->logout();

        return response()->json([
            'status' => $loggedOut,
            'code' => $loggedOut ? 200 : 401,
            'message' => $loggedOut ? 'Logged out successfully' : 'Unable to log out',
        ], $loggedOut ? 200 : 401);
    }

    public function refresh(Request $request): JsonResponse
    {
        $token = $this->service->refreshToken();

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

    public function me(Request $request): JsonResponse
    {
        return $this->jsonResult($this->service->me());
    }

    public function changePassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        return $this->jsonResult($this->service->changePassword($data['current_password'], $data['new_password']));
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
