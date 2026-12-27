<?php

namespace App\Modules\TenantTransactional\v1\VoucherParty\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantTransactional\v1\VoucherParty\Contracts\VoucherPartyServiceInterface;
use App\Modules\TenantTransactional\v1\VoucherParty\Requests\VoucherPartyRequest;
use App\Modules\TenantTransactional\v1\VoucherParty\Resources\VoucherPartyCollection;
use App\Modules\TenantTransactional\v1\VoucherParty\Resources\VoucherPartyResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class VoucherPartyController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected VoucherPartyServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new VoucherPartyCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new VoucherPartyResource($data);
    }

    public function store(VoucherPartyRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new VoucherPartyResource($data, $messages = 'VoucherParty created successfully');
    }

    public function update(VoucherPartyRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new VoucherPartyResource($data, $messages = 'VoucherParty updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'VoucherParty deleted successfully' : 'VoucherParty not found',
        ]);
    }
}
