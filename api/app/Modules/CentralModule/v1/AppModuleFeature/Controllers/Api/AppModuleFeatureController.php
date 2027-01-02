<?php

namespace App\Modules\CentralModule\v1\AppModuleFeature\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\AppModuleFeature\Facades\AppModuleFeatureFacade;
use App\Modules\CentralModule\v1\AppModuleFeature\Requests\AppModuleFeatureRequest;
use App\Modules\CentralModule\v1\AppModuleFeature\Resources\AppModuleFeatureCollection;
use App\Modules\CentralModule\v1\AppModuleFeature\Resources\AppModuleFeatureResource;
use App\Traits\ApiResponseTrait;

class AppModuleFeatureController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = AppModuleFeatureFacade::getAll();

        return new AppModuleFeatureCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = AppModuleFeatureFacade::getById($id);

        return new AppModuleFeatureResource($data);
    }

    public function store(AppModuleFeatureRequest $request): SuccessResource
    {
        $data = AppModuleFeatureFacade::store($request->validated());

        return new AppModuleFeatureResource($data, $messages = 'AppModuleFeature created successfully');
    }

    public function update(AppModuleFeatureRequest $request, string $id): SuccessResource
    {
        $data = AppModuleFeatureFacade::update($request->validated(), $id);

        return new AppModuleFeatureResource($data, $messages = 'AppModuleFeature updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = AppModuleFeatureFacade::delete($id);

        return new SuccessResource(null, $result ? 'AppModuleFeature deleted successfully' : 'AppModuleFeature not found', $result ? 200 : 404);
    }

    public function getModuleFeaturesByRole(int $role_id, int $module_id): SuccessCollection
    {
        $data = AppModuleFeatureFacade::getByRoleAndModule($role_id, $module_id);

        // dd($data);
        return new AppModuleFeatureCollection($data);
    }
}
