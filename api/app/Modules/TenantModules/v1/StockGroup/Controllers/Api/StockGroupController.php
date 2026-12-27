<?php

namespace App\Modules\TenantModules\v1\StockGroup\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\StockGroup\Contracts\StockGroupServiceInterface;
use App\Modules\TenantModules\v1\StockGroup\Requests\StockGroupRequest;
use App\Modules\TenantModules\v1\StockGroup\Resources\StockGroupCollection;
use App\Modules\TenantModules\v1\StockGroup\Resources\StockGroupResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class StockGroupController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected StockGroupServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new StockGroupCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new StockGroupResource($data);
    }

    public function store(StockGroupRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new StockGroupResource($data, $messages = 'StockGroup created successfully');

    }

    public function update(StockGroupRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new StockGroupResource($data, $messages = 'StockGroup updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'StockGroup deleted successfully' : 'StockGroup not found',
        ]);
    }
}
