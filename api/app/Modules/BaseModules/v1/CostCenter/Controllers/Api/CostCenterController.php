<?php

namespace App\Modules\BaseModules\v1\CostCenter\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\CostCenter\Facades\CostCenterFacade;
use App\Modules\BaseModules\v1\CostCenter\Requests\CostCenterRequest;
use App\Modules\BaseModules\v1\CostCenter\Resources\CostCenterCollection;
use App\Modules\BaseModules\v1\CostCenter\Resources\CostCenterResource;
use App\Traits\ApiResponseTrait;

class CostCenterController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = CostCenterFacade::getAll();

        return new CostCenterCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = CostCenterFacade::getById($id);

        return new CostCenterResource($data);
    }

    public function store(CostCenterRequest $request): SuccessResource
    {
        $data = CostCenterFacade::store($request->validated());

        return new CostCenterResource($data, $messages = 'CostCenter created successfully');
    }

    public function update(CostCenterRequest $request, string $id): SuccessResource
    {
        $data = CostCenterFacade::update($request->validated(), $id);

        return new CostCenterResource($data, $messages = 'CostCenter updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = CostCenterFacade::delete($id);

        return new SuccessResource(null, $result ? 'CostCenter deleted successfully' : 'CostCenter not found', $result ? 200 : 404);
    }
}
