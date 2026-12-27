<?php

namespace App\Modules\TenantModules\v1\StockItemSerial\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\StockItemSerial\Contracts\StockItemSerialServiceInterface;
use App\Modules\TenantModules\v1\StockItemSerial\Requests\StockItemSerialRequest;
use App\Modules\TenantModules\v1\StockItemSerial\Resources\StockItemSerialCollection;
use App\Modules\TenantModules\v1\StockItemSerial\Resources\StockItemSerialResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class StockItemSerialController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected StockItemSerialServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new StockItemSerialCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new StockItemSerialResource($data);
    }

    public function store(StockItemSerialRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new StockItemSerialResource($data, $messages = 'StockItemSerial created successfully');
    }

    public function update(StockItemSerialRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new StockItemSerialResource($data, $messages = 'StockItemSerial updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'StockItemSerial deleted successfully' : 'StockItemSerial not found',
        ]);
    }
}
