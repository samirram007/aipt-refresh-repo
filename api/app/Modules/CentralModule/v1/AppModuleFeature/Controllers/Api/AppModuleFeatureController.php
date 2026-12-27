<?php

namespace App\Modules\CentralModule\v1\AppModuleFeature\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\AppModuleFeature\Contracts\AppModuleFeatureServiceInterface;
use App\Modules\CentralModule\v1\AppModuleFeature\Requests\AppModuleFeatureRequest;
use App\Modules\CentralModule\v1\AppModuleFeature\Resources\AppModuleFeatureCollection;
use App\Modules\CentralModule\v1\AppModuleFeature\Resources\AppModuleFeatureResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class AppModuleFeatureController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected AppModuleFeatureServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new AppModuleFeatureCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new AppModuleFeatureResource($data);
    }

    public function store(AppModuleFeatureRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new AppModuleFeatureResource($data, $messages = 'AppModuleFeature created successfully');
    }

    public function update(AppModuleFeatureRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new AppModuleFeatureResource($data, $messages = 'AppModuleFeature updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'AppModuleFeature deleted successfully' : 'AppModuleFeature not found',
        ]);
    }

    public function getModuleFeaturesByRole(int $role_id, int $module_id): SuccessCollection
    {
        $data = $this->service->getByRoleAndModule($role_id, $module_id);

        // dd($data);
        return new AppModuleFeatureCollection($data);
    }
}
