<?php

namespace App\Modules\TenantModules\v1\Shift\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\Shift\Contracts\ShiftServiceInterface;
use App\Modules\TenantModules\v1\Shift\Requests\ShiftRequest;
use App\Modules\TenantModules\v1\Shift\Resources\ShiftCollection;
use App\Modules\TenantModules\v1\Shift\Resources\ShiftResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class ShiftController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected ShiftServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new ShiftCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new ShiftResource($data);
    }

    public function store(ShiftRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new ShiftResource($data, $messages = 'Shift created successfully');
    }

    public function update(ShiftRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new ShiftResource($data, $messages = 'Shift updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'Shift deleted successfully' : 'Shift not found',
        ]);
    }
}
