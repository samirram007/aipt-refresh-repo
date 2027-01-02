<?php

namespace App\Modules\BaseModules\v1\Vendor\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\Vendor\Facades\VendorFacade;
use App\Modules\BaseModules\v1\Vendor\Requests\VendorRequest;
use App\Modules\BaseModules\v1\Vendor\Resources\VendorCollection;
use App\Modules\BaseModules\v1\Vendor\Resources\VendorResource;
use App\Traits\ApiResponseTrait;

class VendorController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = VendorFacade::getAll();

        return new VendorCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = VendorFacade::getById($id);

        return new VendorResource($data);
    }

    public function store(VendorRequest $request): SuccessResource
    {
        $data = VendorFacade::store($request->validated());

        return new VendorResource($data, $messages = 'Vendor created successfully');
    }

    public function update(VendorRequest $request, string $id): SuccessResource
    {
        $data = VendorFacade::update($request->validated(), $id);

        return new VendorResource($data, $messages = 'Vendor updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = VendorFacade::delete($id);

        return new SuccessResource(null, $result ? 'Vendor deleted successfully' : 'Vendor not found', $result ? 200 : 404);
    }
}
