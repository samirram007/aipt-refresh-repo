<?php

namespace App\Modules\CentralModule\v1\AppModule\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\AppModule\Facades\AppModuleFacade;
use App\Modules\CentralModule\v1\AppModule\Requests\AppModuleRequest;
use App\Modules\CentralModule\v1\AppModule\Resources\AppModuleCollection;
use App\Modules\CentralModule\v1\AppModule\Resources\AppModuleResource;
use App\Traits\ApiResponseTrait;

class AppModuleController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = AppModuleFacade::getAll();

        return new AppModuleCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = AppModuleFacade::getById($id);

        return new AppModuleResource($data);
    }

    public function store(AppModuleRequest $request): SuccessResource
    {
        $data = AppModuleFacade::store($request->validated());

        return new AppModuleResource($data, $messages = 'AppModule created successfully');
    }

    public function update(AppModuleRequest $request, string $id): SuccessResource
    {
        $data = AppModuleFacade::update($request->validated(), $id);

        return new AppModuleResource($data, $messages = 'AppModule updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = AppModuleFacade::delete($id);

        return new SuccessResource(null, $result ? 'AppModule deleted successfully' : 'AppModule not found', $result ? 200 : 404);
    }
}
