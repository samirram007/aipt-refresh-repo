<?php

namespace App\Modules\BaseModules\v1\Setting\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\Setting\Facades\SettingFacade;
use App\Modules\BaseModules\v1\Setting\Requests\SettingRequest;
use App\Modules\BaseModules\v1\Setting\Resources\SettingCollection;
use App\Modules\BaseModules\v1\Setting\Resources\SettingResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class SettingController extends Controller
{
    use ApiResponseTrait;

    public function index(): JsonResponse
    {
        $data = SettingFacade::getAll();

        return (new SettingCollection($data))->response();
    }

    public function show(string $id): JsonResponse
    {
        $data = SettingFacade::getById($id);

        return $this->resourceResponse(
            new SettingResource($data),
            'Setting retrieved successfully'
        );
    }

    public function store(SettingRequest $request): JsonResponse
    {
        $data = SettingFacade::store($request->validated());

        return $this->resourceResponse(
            new SettingResource($data),
            'Setting created successfully',
            201
        );
    }

    public function update(SettingRequest $request, string $id): JsonResponse
    {
        $data = SettingFacade::update($request->validated(), $id);

        return $this->resourceResponse(
            new SettingResource($data),
            'Setting updated successfully'
        );
    }

    public function destroy(string $id): SuccessResource
    {
        $result = SettingFacade::delete($id);

        return new SuccessResource(null, $result ? 'Setting deleted successfully' : 'Setting not found', $result ? 200 : 404);
    }
}
