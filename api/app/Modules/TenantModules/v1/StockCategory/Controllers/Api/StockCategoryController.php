<?php

namespace App\Modules\TenantModules\v1\StockCategory\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\StockCategory\Contracts\StockCategoryServiceInterface;
use App\Modules\TenantModules\v1\StockCategory\Requests\StockCategoryRequest;
use App\Modules\TenantModules\v1\StockCategory\Resources\StockCategoryCollection;
use App\Modules\TenantModules\v1\StockCategory\Resources\StockCategoryResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class StockCategoryController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected StockCategoryServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new StockCategoryCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new StockCategoryResource($data);
    }

    public function store(StockCategoryRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new StockCategoryResource($data, $messages = 'StockCategory created successfully');
    }

    public function update(StockCategoryRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new StockCategoryResource($data, $messages = 'StockCategory updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'StockCategory deleted successfully' : 'StockCategory not found',
        ]);
    }
}
