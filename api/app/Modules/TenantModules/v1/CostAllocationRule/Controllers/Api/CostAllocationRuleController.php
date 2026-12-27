<?php

namespace App\Modules\TenantModules\v1\CostAllocationRule\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\CostAllocationRule\Contracts\CostAllocationRuleServiceInterface;
use App\Modules\TenantModules\v1\CostAllocationRule\Requests\CostAllocationRuleRequest;
use App\Modules\TenantModules\v1\CostAllocationRule\Resources\CostAllocationRuleCollection;
use App\Modules\TenantModules\v1\CostAllocationRule\Resources\CostAllocationRuleResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class CostAllocationRuleController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected CostAllocationRuleServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new CostAllocationRuleCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new CostAllocationRuleResource($data);
    }

    public function store(CostAllocationRuleRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new CostAllocationRuleResource($data, $messages = 'CostAllocationRule created successfully');
    }

    public function update(CostAllocationRuleRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new CostAllocationRuleResource($data, $messages = 'CostAllocationRule updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'CostAllocationRule deleted successfully' : 'CostAllocationRule not found',
        ]);
    }
}
