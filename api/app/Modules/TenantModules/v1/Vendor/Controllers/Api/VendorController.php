<?php

namespace App\Modules\TenantModules\v1\Vendor\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\Vendor\Contracts\VendorServiceInterface;
use App\Modules\TenantModules\v1\Vendor\Requests\VendorRequest;
use App\Modules\TenantModules\v1\Vendor\Resources\VendorCollection;
use App\Modules\TenantModules\v1\Vendor\Resources\VendorResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class VendorController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected VendorServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new VendorCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new VendorResource($data);
    }

    public function store(VendorRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new VendorResource($data, $messages = 'Vendor created successfully');
    }

    public function update(VendorRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new VendorResource($data, $messages = 'Vendor updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'Vendor deleted successfully' : 'Vendor not found',
        ]);
    }
}
