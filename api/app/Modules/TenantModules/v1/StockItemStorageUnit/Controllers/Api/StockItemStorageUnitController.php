<?php

namespace App\Modules\TenantModules\v1\StockItemStorageUnit\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\StockItemStorageUnit\Contracts\StockItemStorageUnitServiceInterface;
use App\Modules\TenantModules\v1\StockItemStorageUnit\Requests\StockItemStorageUnitRequest;
use App\Modules\TenantModules\v1\StockItemStorageUnit\Resources\StockItemStorageUnitCollection;
use App\Modules\TenantModules\v1\StockItemStorageUnit\Resources\StockItemStorageUnitResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class StockItemStorageUnitController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected StockItemStorageUnitServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new StockItemStorageUnitCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new StockItemStorageUnitResource($data);
    }

    public function store(StockItemStorageUnitRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new StockItemStorageUnitResource($data, $messages = 'StockItemStorageUnit created successfully');
    }

    public function update(StockItemStorageUnitRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new StockItemStorageUnitResource($data, $messages = 'StockItemStorageUnit updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'StockItemStorageUnit deleted successfully' : 'StockItemStorageUnit not found',
        ]);
    }
}
