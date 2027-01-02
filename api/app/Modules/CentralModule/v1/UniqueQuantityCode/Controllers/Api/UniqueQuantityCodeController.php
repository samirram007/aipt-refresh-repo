<?php

namespace App\Modules\CentralModule\v1\UniqueQuantityCode\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\UniqueQuantityCode\Facades\UniqueQuantityCodeFacade;
use App\Modules\CentralModule\v1\UniqueQuantityCode\Requests\UniqueQuantityCodeRequest;
use App\Modules\CentralModule\v1\UniqueQuantityCode\Resources\UniqueQuantityCodeCollection;
use App\Modules\CentralModule\v1\UniqueQuantityCode\Resources\UniqueQuantityCodeResource;
use App\Traits\ApiResponseTrait;

class UniqueQuantityCodeController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = UniqueQuantityCodeFacade::getAll();

        return new UniqueQuantityCodeCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = UniqueQuantityCodeFacade::getById($id);

        return new UniqueQuantityCodeResource($data);
    }

    public function store(UniqueQuantityCodeRequest $request): SuccessResource
    {
        $data = UniqueQuantityCodeFacade::store($request->validated());

        return new UniqueQuantityCodeResource($data, $messages = 'UniqueQuantityCode created successfully');
    }

    public function update(UniqueQuantityCodeRequest $request, string $id): SuccessResource
    {
        $data = UniqueQuantityCodeFacade::update($request->validated(), $id);

        return new UniqueQuantityCodeResource($data, $messages = 'UniqueQuantityCode updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = UniqueQuantityCodeFacade::delete($id);

        return new SuccessResource(null, $result ? 'UniqueQuantityCode deleted successfully' : 'UniqueQuantityCode not found', $result ? 200 : 404);
    }
}
