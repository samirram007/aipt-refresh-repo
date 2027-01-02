<?php

namespace App\Modules\BaseModules\v1\SalaryComponent\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\SalaryComponent\Facades\SalaryComponentFacade;
use App\Modules\BaseModules\v1\SalaryComponent\Requests\SalaryComponentRequest;
use App\Modules\BaseModules\v1\SalaryComponent\Resources\SalaryComponentCollection;
use App\Modules\BaseModules\v1\SalaryComponent\Resources\SalaryComponentResource;
use App\Traits\ApiResponseTrait;

class SalaryComponentController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = SalaryComponentFacade::getAll();

        return new SalaryComponentCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = SalaryComponentFacade::getById($id);

        return new SalaryComponentResource($data);
    }

    public function store(SalaryComponentRequest $request): SuccessResource
    {
        $data = SalaryComponentFacade::store($request->validated());

        return new SalaryComponentResource($data, $messages = 'SalaryComponent created successfully');
    }

    public function update(SalaryComponentRequest $request, string $id): SuccessResource
    {
        $data = SalaryComponentFacade::update($request->validated(), $id);

        return new SalaryComponentResource($data, $messages = 'SalaryComponent updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = SalaryComponentFacade::delete($id);

        return new SuccessResource(null, $result ? 'SalaryComponent deleted successfully' : 'SalaryComponent not found', $result ? 200 : 404);
    }
}
