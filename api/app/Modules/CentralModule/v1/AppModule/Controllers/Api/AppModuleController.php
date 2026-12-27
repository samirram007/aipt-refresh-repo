<?php

namespace App\Modules\CentralModule\v1\AppModule\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\AppModule\Contracts\AppModuleServiceInterface;
use App\Modules\CentralModule\v1\AppModule\Requests\AppModuleRequest;
use App\Modules\CentralModule\v1\AppModule\Resources\AppModuleCollection;
use App\Modules\CentralModule\v1\AppModule\Resources\AppModuleResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class AppModuleController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected AppModuleServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new AppModuleCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new AppModuleResource($data);
    }

    public function store(AppModuleRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new AppModuleResource($data, $messages = 'AppModule created successfully');
    }

    public function update(AppModuleRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new AppModuleResource($data, $messages = 'AppModule updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'AppModule deleted successfully' : 'AppModule not found',
        ]);
    }
}
