<?php

namespace App\Modules\BaseModules\v1\SalaryStructure\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\SalaryStructure\Facades\SalaryStructureFacade;
use App\Modules\BaseModules\v1\SalaryStructure\Requests\SalaryStructureRequest;
use App\Modules\BaseModules\v1\SalaryStructure\Resources\SalaryStructureCollection;
use App\Modules\BaseModules\v1\SalaryStructure\Resources\SalaryStructureResource;
use App\Traits\ApiResponseTrait;

class SalaryStructureController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = SalaryStructureFacade::getAll();

        return new SalaryStructureCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = SalaryStructureFacade::getById($id);

        return new SalaryStructureResource($data);
    }

    public function store(SalaryStructureRequest $request): SuccessResource
    {
        $data = SalaryStructureFacade::store($request->validated());

        return new SalaryStructureResource($data, $messages = 'SalaryStructure created successfully');
    }

    public function update(SalaryStructureRequest $request, string $id): SuccessResource
    {
        $data = SalaryStructureFacade::update($request->validated(), $id);

        return new SalaryStructureResource($data, $messages = 'SalaryStructure updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = SalaryStructureFacade::delete($id);

        return new SuccessResource(null, $result ? 'SalaryStructure deleted successfully' : 'SalaryStructure not found', $result ? 200 : 404);
    }
}
