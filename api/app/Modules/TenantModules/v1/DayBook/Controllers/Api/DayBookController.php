<?php

namespace App\Modules\TenantModules\v1\DayBook\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\DayBook\Contracts\DayBookServiceInterface;
use App\Modules\TenantModules\v1\DayBook\Requests\DayBookRequest;
use App\Modules\TenantModules\v1\DayBook\Resources\DayBookResource;
use App\Modules\TenantTransactional\v1\Voucher\Resources\VoucherCollection;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class DayBookController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected DayBookServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new VoucherCollection($data);
    }

    public function dayBooksSelf(): SuccessCollection
    {
        $data = $this->service->dayBooksSelf();

        return new VoucherCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new DayBookResource($data);
    }

    public function store(DayBookRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new DayBookResource($data, $messages = 'DayBook created successfully');
    }

    public function update(DayBookRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new DayBookResource($data, $messages = 'DayBook updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'DayBook deleted successfully' : 'DayBook not found',
        ]);
    }
}
