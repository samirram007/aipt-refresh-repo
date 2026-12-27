<?php

namespace App\Modules\CentralModule\v1\Platform\Controllers\Api;

use App\Modules\CentralModule\v1\Platform\Services\PlatformUserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

class PlatformUserDashboardController extends Controller
{
    public function __construct(private PlatformUserService $service) {}

    public function show(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Platform dashboard fetched successfully',
            'data' => $this->service->dashboard(),
        ]);
    }
}
