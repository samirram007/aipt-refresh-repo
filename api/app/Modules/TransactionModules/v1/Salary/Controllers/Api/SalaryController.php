<?php

namespace App\Modules\TransactionModules\v1\Salary\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TransactionModules\v1\Salary\Facades\SalaryFacade;
use App\Modules\TransactionModules\v1\Salary\Requests\SalaryRequest;
use App\Modules\TransactionModules\v1\Salary\Resources\SalaryCollection;
use App\Modules\TransactionModules\v1\Salary\Resources\SalaryResource;
use App\Traits\ApiResponseTrait;

class SalaryController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = SalaryFacade::getAll();

        return new SalaryCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = SalaryFacade::getById($id);

        return new SalaryResource($data);
    }

    public function store(SalaryRequest $request): SuccessResource
    {
        $data = SalaryFacade::store($request->validated());

        return new SalaryResource($data, $messages = 'Salary created successfully');
    }

    public function update(SalaryRequest $request, string $id): SuccessResource
    {
        $data = SalaryFacade::update($request->validated(), $id);

        return new SalaryResource($data, $messages = 'Salary updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = SalaryFacade::delete($id);

        return new SuccessResource(null, $result ? 'Salary deleted successfully' : 'Salary not found', $result ? 200 : 404);
    }
}
