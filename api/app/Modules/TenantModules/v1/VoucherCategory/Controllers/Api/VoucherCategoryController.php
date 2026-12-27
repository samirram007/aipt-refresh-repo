<?php

namespace App\Modules\TenantModules\v1\VoucherCategory\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\VoucherCategory\Contracts\VoucherCategoryServiceInterface;
use App\Modules\TenantModules\v1\VoucherCategory\Requests\VoucherCategoryRequest;
use App\Modules\TenantModules\v1\VoucherCategory\Resources\VoucherCategoryCollection;
use App\Modules\TenantModules\v1\VoucherCategory\Resources\VoucherCategoryResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class VoucherCategoryController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected VoucherCategoryServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new VoucherCategoryCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new VoucherCategoryResource($data);
    }

    public function store(VoucherCategoryRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new VoucherCategoryResource($data, $messages = 'VoucherCategory created successfully');
    }

    public function update(VoucherCategoryRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new VoucherCategoryResource($data, $messages = 'VoucherCategory updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'VoucherCategory deleted successfully' : 'VoucherCategory not found',
        ]);
    }
}
