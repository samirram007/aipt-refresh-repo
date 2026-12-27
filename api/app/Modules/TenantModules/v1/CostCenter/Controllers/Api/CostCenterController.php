<?php

namespace App\Modules\TenantModules\v1\CostCenter\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\CostCenter\Contracts\CostCenterServiceInterface;
use App\Modules\TenantModules\v1\CostCenter\Requests\CostCenterRequest;
use App\Modules\TenantModules\v1\CostCenter\Resources\CostCenterCollection;
use App\Modules\TenantModules\v1\CostCenter\Resources\CostCenterResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class CostCenterController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected CostCenterServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new CostCenterCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new CostCenterResource($data);
    }

    public function store(CostCenterRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new CostCenterResource($data, $messages = 'CostCenter created successfully');
    }

    public function update(CostCenterRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new CostCenterResource($data, $messages = 'CostCenter updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'CostCenter deleted successfully' : 'CostCenter not found',
        ]);
    }
}
