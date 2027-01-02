<?php

namespace App\Modules\BaseModules\v1\StorageUnit\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\StorageUnit\Facades\StorageUnitFacade;
use App\Modules\BaseModules\v1\StorageUnit\Requests\StorageUnitRequest;
use App\Modules\BaseModules\v1\StorageUnit\Resources\StorageUnitCollection;
use App\Modules\BaseModules\v1\StorageUnit\Resources\StorageUnitResource;
use App\Traits\ApiResponseTrait;

class StorageUnitController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = StorageUnitFacade::getAll();

        return new StorageUnitCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = StorageUnitFacade::getById($id);

        return new StorageUnitResource($data);
    }

    public function store(StorageUnitRequest $request): SuccessResource
    {
        $data = StorageUnitFacade::store($request->validated());

        return new StorageUnitResource($data, $messages = 'StorageUnit created successfully');
    }

    public function update(StorageUnitRequest $request, string $id): SuccessResource
    {
        $data = StorageUnitFacade::update($request->validated(), $id);

        return new StorageUnitResource($data, $messages = 'StorageUnit updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = StorageUnitFacade::delete($id);

        return new SuccessResource(null, $result ? 'StorageUnit deleted successfully' : 'StorageUnit not found', $result ? 200 : 404);
    }
}
