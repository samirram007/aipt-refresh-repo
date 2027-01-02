<?php

namespace App\Modules\BaseModules\v1\Supplier\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\Supplier\Facades\SupplierFacade;
use App\Modules\BaseModules\v1\Supplier\Requests\SupplierRequest;
use App\Modules\BaseModules\v1\Supplier\Resources\SupplierCollection;
use App\Modules\BaseModules\v1\Supplier\Resources\SupplierResource;
use App\Traits\ApiResponseTrait;

class SupplierController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = SupplierFacade::getAll();

        return new SupplierCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = SupplierFacade::getById($id);

        return new SupplierResource($data);
    }

    public function store(SupplierRequest $request): SuccessResource
    {

        $data = SupplierFacade::store($request->validated());

        return new SupplierResource($data, $messages = 'Supplier created successfully');
    }

    public function update(SupplierRequest $request, string $id): SuccessResource
    {
        $data = SupplierFacade::update($request->validated(), $id);

        return new SupplierResource($data, $messages = 'Supplier updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = SupplierFacade::delete($id);

        return new SuccessResource(null, $result ? 'Supplier deleted successfully' : 'Supplier not found', $result ? 200 : 404);
    }
}
