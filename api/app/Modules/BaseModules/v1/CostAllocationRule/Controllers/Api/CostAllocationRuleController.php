<?php

namespace App\Modules\BaseModules\v1\CostAllocationRule\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\CostAllocationRule\Facades\CostAllocationRuleFacade;
use App\Modules\BaseModules\v1\CostAllocationRule\Requests\CostAllocationRuleRequest;
use App\Modules\BaseModules\v1\CostAllocationRule\Resources\CostAllocationRuleCollection;
use App\Modules\BaseModules\v1\CostAllocationRule\Resources\CostAllocationRuleResource;
use App\Traits\ApiResponseTrait;

class CostAllocationRuleController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = CostAllocationRuleFacade::getAll();

        return new CostAllocationRuleCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = CostAllocationRuleFacade::getById($id);

        return new CostAllocationRuleResource($data);
    }

    public function store(CostAllocationRuleRequest $request): SuccessResource
    {
        $data = CostAllocationRuleFacade::store($request->validated());

        return new CostAllocationRuleResource($data, $messages = 'CostAllocationRule created successfully');
    }

    public function update(CostAllocationRuleRequest $request, string $id): SuccessResource
    {
        $data = CostAllocationRuleFacade::update($request->validated(), $id);

        return new CostAllocationRuleResource($data, $messages = 'CostAllocationRule updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = CostAllocationRuleFacade::delete($id);

        return new SuccessResource(null, $result ? 'CostAllocationRule deleted successfully' : 'CostAllocationRule not found', $result ? 200 : 404);
    }
}
