<?php

namespace App\Modules\TenantModules\v1\DeliveryPlace\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\DeliveryPlace\Contracts\DeliveryPlaceServiceInterface;
use App\Modules\TenantModules\v1\DeliveryPlace\Requests\DeliveryPlaceRequest;
use App\Modules\TenantModules\v1\DeliveryPlace\Resources\DeliveryPlaceCollection;
use App\Modules\TenantModules\v1\DeliveryPlace\Resources\DeliveryPlaceResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class DeliveryPlaceController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected DeliveryPlaceServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new DeliveryPlaceCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new DeliveryPlaceResource($data);
    }

    public function store(DeliveryPlaceRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new DeliveryPlaceResource($data, $messages = 'DeliveryPlace created successfully');
    }

    public function update(DeliveryPlaceRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new DeliveryPlaceResource($data, $messages = 'DeliveryPlace updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'DeliveryPlace deleted successfully' : 'DeliveryPlace not found',
        ]);
    }
}
