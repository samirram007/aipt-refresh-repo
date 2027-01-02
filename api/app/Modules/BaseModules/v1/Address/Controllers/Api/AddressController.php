<?php

namespace App\Modules\BaseModules\v1\Address\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\Address\Facades\AddressFacade;
use App\Modules\BaseModules\v1\Address\Requests\AddressRequest;
use App\Modules\BaseModules\v1\Address\Resources\AddressCollection;
use App\Modules\BaseModules\v1\Address\Resources\AddressResource;
use App\Traits\ApiResponseTrait;

class AddressController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = AddressFacade::getAll();

        return new AddressCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = AddressFacade::getById($id);

        return new AddressResource($data);
    }

    public function store(AddressRequest $request): SuccessResource
    {
        $data = AddressFacade::store($request->validated());

        return new AddressResource($data, $messages = 'Address created successfully');
    }

    public function update(AddressRequest $request, string $id): SuccessResource
    {
        $data = AddressFacade::update($request->validated(), $id);

        return new AddressResource($data, $messages = 'Address updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = AddressFacade::delete($id);

        return new SuccessResource(null, $result ? 'Address deleted successfully' : 'Address not found', $result ? 200 : 404);
    }
}
