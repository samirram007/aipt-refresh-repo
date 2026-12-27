<?php

namespace App\Modules\TenantModules\v1\Module\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Modules\TenantModules\v1\Module\Contracts\ModuleServiceInterface;
use App\Modules\TenantModules\v1\Module\Requests\ModuleRequest;
use App\Modules\TenantModules\v1\Module\Resources\ModuleCollection;
use App\Modules\TenantModules\v1\Module\Resources\ModuleResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class ModuleController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected ModuleServiceInterface $service) {}

    public function index(): JsonResponse
    {
        $data = $this->service->getAll();

        return (new ModuleCollection($data))->response();
    }

    public function show(string $id): JsonResponse
    {
        $data = $this->service->getById($id);

        return $this->resourceResponse(
            new ModuleResource($data),
            'Module retrieved successfully'
        );
    }

    public function store(ModuleRequest $request): JsonResponse
    {
        $data = $this->service->store($request->validated());

        return $this->resourceResponse(
            new ModuleResource($data),
            'Module created successfully',
            201
        );
    }

    public function update(ModuleRequest $request, string $id): JsonResponse
    {
        $data = $this->service->update($request->validated(), $id);

        return $this->resourceResponse(
            new ModuleResource($data),
            'Module updated successfully'
        );
    }

    public function destroy(string $id): JsonResponse
    {
        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'Module deleted successfully' : 'Module not found',
        ]);
    }
}
