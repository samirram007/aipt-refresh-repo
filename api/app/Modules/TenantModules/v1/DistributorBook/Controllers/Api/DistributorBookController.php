<?php

namespace App\Modules\TenantModules\v1\DistributorBook\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\DistributorBook\Contracts\DistributorBookServiceInterface;
use App\Modules\TenantModules\v1\DistributorBook\Requests\DistributorBookRequest;
use App\Modules\TenantModules\v1\DistributorBook\Resources\DistributorBookCollection;
use App\Modules\TenantModules\v1\DistributorBook\Resources\DistributorBookResource;
use App\Modules\TenantTransactional\v1\Voucher\Resources\VoucherCollection;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class DistributorBookController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected DistributorBookServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new DistributorBookCollection($data);
    }

    public function show(string $id): SuccessCollection
    {
        $data = $this->service->getById($id);

        return new VoucherCollection($data);
    }

    public function store(DistributorBookRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new DistributorBookResource($data, $messages = 'DistributorBook created successfully');
    }

    public function update(DistributorBookRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new DistributorBookResource($data, $messages = 'DistributorBook updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'DistributorBook deleted successfully' : 'DistributorBook not found',
        ]);
    }
}
