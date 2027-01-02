<?php

namespace App\Modules\BaseModules\v1\Module\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\Module\Facades\ModuleFacade;
use App\Modules\BaseModules\v1\Module\Requests\ModuleRequest;
use App\Modules\BaseModules\v1\Module\Resources\ModuleCollection;
use App\Modules\BaseModules\v1\Module\Resources\ModuleResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class ModuleController extends Controller
{
    use ApiResponseTrait;

    public function index(): JsonResponse
    {
        $data = ModuleFacade::getAll();

        return (new ModuleCollection($data))->response();
    }

    public function show(string $id): JsonResponse
    {
        $data = ModuleFacade::getById($id);

        return $this->resourceResponse(
            new ModuleResource($data),
            'Module retrieved successfully'
        );
    }

    public function store(ModuleRequest $request): JsonResponse
    {
        $data = ModuleFacade::store($request->validated());

        return $this->resourceResponse(
            new ModuleResource($data),
            'Module created successfully',
            201
        );
    }

    public function update(ModuleRequest $request, string $id): JsonResponse
    {
        $data = ModuleFacade::update($request->validated(), $id);

        return $this->resourceResponse(
            new ModuleResource($data),
            'Module updated successfully'
        );
    }

    public function destroy(string $id): SuccessResource
    {
        $result = ModuleFacade::delete($id);

        return new SuccessResource(null, $result ? 'Module deleted successfully' : 'Module not found', $result ? 200 : 404);
    }
}
