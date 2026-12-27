<?php

namespace App\Modules\CentralModule\v1\GstRegistrationType\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\GstRegistrationType\Contracts\GstRegistrationTypeServiceInterface;
use App\Modules\CentralModule\v1\GstRegistrationType\Requests\GstRegistrationTypeRequest;
use App\Modules\CentralModule\v1\GstRegistrationType\Resources\GstRegistrationTypeCollection;
use App\Modules\CentralModule\v1\GstRegistrationType\Resources\GstRegistrationTypeResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class GstRegistrationTypeController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected GstRegistrationTypeServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new GstRegistrationTypeCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new GstRegistrationTypeResource($data);
    }

    public function store(GstRegistrationTypeRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new GstRegistrationTypeResource($data, $messages = 'GstRegistrationType created successfully');
    }

    public function update(GstRegistrationTypeRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new GstRegistrationTypeResource($data, $messages = 'GstRegistrationType updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'GstRegistrationType deleted successfully' : 'GstRegistrationType not found',
        ]);
    }
}
