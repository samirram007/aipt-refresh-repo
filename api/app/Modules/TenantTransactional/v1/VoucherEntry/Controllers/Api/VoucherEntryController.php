<?php

namespace App\Modules\TenantTransactional\v1\VoucherEntry\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantTransactional\v1\VoucherEntry\Contracts\VoucherEntryServiceInterface;
use App\Modules\TenantTransactional\v1\VoucherEntry\Requests\VoucherEntryRequest;
use App\Modules\TenantTransactional\v1\VoucherEntry\Resources\VoucherEntryCollection;
use App\Modules\TenantTransactional\v1\VoucherEntry\Resources\VoucherEntryResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class VoucherEntryController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected VoucherEntryServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new VoucherEntryCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new VoucherEntryResource($data);
    }

    public function store(VoucherEntryRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new VoucherEntryResource($data, $messages = 'VoucherEntry created successfully');
    }

    public function update(VoucherEntryRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new VoucherEntryResource($data, $messages = 'VoucherEntry updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'VoucherEntry deleted successfully' : 'VoucherEntry not found',
        ]);
    }
}
