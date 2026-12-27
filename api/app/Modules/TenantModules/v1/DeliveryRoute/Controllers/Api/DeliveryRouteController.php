<?php

namespace App\Modules\TenantModules\v1\DeliveryRoute\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\DeliveryRoute\Contracts\DeliveryRouteServiceInterface;
use App\Modules\TenantModules\v1\DeliveryRoute\Requests\DeliveryRouteRequest;
use App\Modules\TenantModules\v1\DeliveryRoute\Resources\DeliveryRouteCollection;
use App\Modules\TenantModules\v1\DeliveryRoute\Resources\DeliveryRouteResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class DeliveryRouteController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected DeliveryRouteServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new DeliveryRouteCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new DeliveryRouteResource($data);
    }

    public function store(DeliveryRouteRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new DeliveryRouteResource($data, $messages = 'DeliveryRoute created successfully');
    }

    public function update(DeliveryRouteRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new DeliveryRouteResource($data, $messages = 'DeliveryRoute updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'DeliveryRoute deleted successfully' : 'DeliveryRoute not found',
        ]);
    }
}
