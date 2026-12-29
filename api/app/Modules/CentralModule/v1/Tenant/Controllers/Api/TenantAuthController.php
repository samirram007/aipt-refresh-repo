<?php

namespace App\Modules\CentralModule\v1\Tenant\Controllers\Api;

use App\Modules\CentralModule\v1\Tenant\Facades\TenantAuthFacade;
use App\Modules\CentralModule\v1\Tenant\Requests\TenantLoginRequest;
use App\Modules\CentralModule\v1\Tenant\Requests\TenantRegistrationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

class TenantAuthController extends Controller
{
    public function login(TenantLoginRequest $request): JsonResponse
    {
        return $this->jsonResult(TenantAuthFacade::login($request->validated()));
    }

    public function register(TenantRegistrationRequest $request): JsonResponse
    {
        return $this->jsonResult(TenantAuthFacade::register($request->validated()));
    }

    public function logout(): JsonResponse
    {
        $loggedOut = TenantAuthFacade::logout();

        return response()->json([
            'status' => $loggedOut,
            'code' => $loggedOut ? 200 : 401,
            'message' => $loggedOut ? 'Logged out successfully' : 'Unable to log out',
        ], $loggedOut ? 200 : 401);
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
