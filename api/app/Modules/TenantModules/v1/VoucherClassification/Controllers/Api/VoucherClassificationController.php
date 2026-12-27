<?php

namespace App\Modules\TenantModules\v1\VoucherClassification\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\VoucherClassification\Contracts\VoucherClassificationServiceInterface;
use App\Modules\TenantModules\v1\VoucherClassification\Requests\VoucherClassificationRequest;
use App\Modules\TenantModules\v1\VoucherClassification\Resources\VoucherClassificationCollection;
use App\Modules\TenantModules\v1\VoucherClassification\Resources\VoucherClassificationResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class VoucherClassificationController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected VoucherClassificationServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new VoucherClassificationCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new VoucherClassificationResource($data);
    }

    public function store(VoucherClassificationRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new VoucherClassificationResource($data, $messages = 'VoucherClassification created successfully');
    }

    public function update(VoucherClassificationRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new VoucherClassificationResource($data, $messages = 'VoucherClassification updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'VoucherClassification deleted successfully' : 'VoucherClassification not found',
        ]);
    }
}
