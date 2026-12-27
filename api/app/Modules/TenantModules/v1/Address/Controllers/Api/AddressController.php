<?php

namespace App\Modules\TenantModules\v1\Address\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\Address\Contracts\AddressServiceInterface;
use App\Modules\TenantModules\v1\Address\Requests\AddressRequest;
use App\Modules\TenantModules\v1\Address\Resources\AddressCollection;
use App\Modules\TenantModules\v1\Address\Resources\AddressResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class AddressController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected AddressServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new AddressCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new AddressResource($data);
    }

    public function store(AddressRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new AddressResource($data, $messages = 'Address created successfully');
    }

    public function update(AddressRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new AddressResource($data, $messages = 'Address updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'Address deleted successfully' : 'Address not found',
        ]);
    }
}
