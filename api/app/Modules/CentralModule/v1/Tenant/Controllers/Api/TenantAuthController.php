<?php

namespace App\Modules\CentralModule\v1\Tenant\Controllers\Api;

use App\Modules\CentralModule\v1\Tenant\Facades\TenantAuthFacade;
use App\Modules\CentralModule\v1\Tenant\Requests\TenantLoginRequest;
use App\Modules\CentralModule\v1\Tenant\Requests\TenantRegistrationRequest;
use App\Modules\CentralModule\v1\Tenant\Resources\TenantResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

class TenantAuthController extends Controller
{

protected $domain;

    protected $token_expire_duration;

     public function __construct(
    
    ) {
        $this->domain = strtolower(config('session.domain'));
        // $this->token_expire_duration = env('TOKEN_EXPIRE_DURATION', 30000);
        $this->token_expire_duration = config('session.lifetime') * 60;
    }

    public function login(TenantLoginRequest $request): JsonResponse
    {
        // return $this->jsonResult(TenantAuthFacade::login($request->validated()));

        return $this->respondWithToken(TenantAuthFacade::login($request->validated()), 'Login successful!');

    }

    public function register(TenantRegistrationRequest $request): JsonResponse
    {
        return $this->jsonResult(TenantAuthFacade::register($request->validated()));
    }

    public function me(): JsonResponse
    {
        $result = TenantAuthFacade::me();

        if (isset($result['error'])) {
            return $this->jsonResult($result);
        }

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Tenant fetched successfully',
            'tenant' => TenantResource::make($result),
        ]);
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

      protected function respondWithToken(string $token, string $message = 'Authenticated successfully!')
    {

        // $cookie = cookie(
        //     'token',
        //     $token,
        //     $this->token_expire_duration,
        //     '/',
        //     $this->domain,
        //     true,
        //     true,
        //     true,
        //     'None'
        // );
        $cookie = [];
        // Log::info(' cookie', ['cookie' => $cookie]);

        return response()->json([
            'token' => $token,
            'success' => true,
            'code' => 200,
            'message' => $message,
            'token_type' => 'bearer',
            'expires_in' => $this->token_expire_duration,
        ]) ;
    }
}
