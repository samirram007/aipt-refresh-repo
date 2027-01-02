<?php

namespace App\Modules\BaseModules\v1\Customer\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\Customer\Facades\CustomerFacade;
use App\Modules\BaseModules\v1\Customer\Requests\CustomerRequest;
use App\Modules\BaseModules\v1\Customer\Resources\CustomerCollection;
use App\Modules\BaseModules\v1\Customer\Resources\CustomerResource;
use App\Traits\ApiResponseTrait;

class CustomerController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = CustomerFacade::getAll();

        return new CustomerCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = CustomerFacade::getById($id);

        return new CustomerResource($data);
    }

    public function store(CustomerRequest $request): SuccessResource
    {
        $data = CustomerFacade::store($request->validated());

        return new CustomerResource($data, $messages = 'Customer created successfully');
    }

    public function update(CustomerRequest $request, string $id): SuccessResource
    {
        $data = CustomerFacade::update($request->validated(), $id);

        return new CustomerResource($data, $messages = 'Customer updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = CustomerFacade::delete($id);

        return new SuccessResource(null, $result ? 'Customer deleted successfully' : 'Customer not found', $result ? 200 : 404);
    }
}
