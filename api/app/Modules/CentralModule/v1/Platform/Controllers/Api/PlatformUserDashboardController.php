<?php

namespace App\Modules\CentralModule\v1\Platform\Controllers\Api;

use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\Platform\Facades\PlatformUserFacade;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

class PlatformUserDashboardController extends Controller
{
    public function show(): JsonResponse|SuccessResource
    {
        return new SuccessResource(PlatformUserFacade::dashboard(), 'Platform dashboard fetched successfully', 200);
    }
}
