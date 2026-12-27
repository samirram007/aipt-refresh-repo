<?php

namespace App\Modules\TenantModules\v1\SalaryStructure\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\SalaryStructure\Contracts\SalaryStructureServiceInterface;
use App\Modules\TenantModules\v1\SalaryStructure\Requests\SalaryStructureRequest;
use App\Modules\TenantModules\v1\SalaryStructure\Resources\SalaryStructureCollection;
use App\Modules\TenantModules\v1\SalaryStructure\Resources\SalaryStructureResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class SalaryStructureController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected SalaryStructureServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new SalaryStructureCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new SalaryStructureResource($data);
    }

    public function store(SalaryStructureRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new SalaryStructureResource($data, $messages = 'SalaryStructure created successfully');
    }

    public function update(SalaryStructureRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new SalaryStructureResource($data, $messages = 'SalaryStructure updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'SalaryStructure deleted successfully' : 'SalaryStructure not found',
        ]);
    }
}
