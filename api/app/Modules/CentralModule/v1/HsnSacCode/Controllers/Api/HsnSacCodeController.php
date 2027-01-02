<?php

namespace App\Modules\CentralModule\v1\HsnSacCode\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\HsnSacCode\Facades\HsnSacCodeFacade;
use App\Modules\CentralModule\v1\HsnSacCode\Requests\HsnSacCodeRequest;
use App\Modules\CentralModule\v1\HsnSacCode\Resources\HsnSacCodeCollection;
use App\Modules\CentralModule\v1\HsnSacCode\Resources\HsnSacCodeResource;
use App\Traits\ApiResponseTrait;

class HsnSacCodeController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = HsnSacCodeFacade::getAll();

        return new HsnSacCodeCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = HsnSacCodeFacade::getById($id);

        return new HsnSacCodeResource($data);
    }

    public function store(HsnSacCodeRequest $request): SuccessResource
    {
        $data = HsnSacCodeFacade::store($request->validated());

        return new HsnSacCodeResource($data, $messages = 'HsnSacCode created successfully');
    }

    public function update(HsnSacCodeRequest $request, string $id): SuccessResource
    {
        $data = HsnSacCodeFacade::update($request->validated(), $id);

        return new HsnSacCodeResource($data, $messages = 'HsnSacCode updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = HsnSacCodeFacade::delete($id);

        return new SuccessResource(null, $result ? 'HsnSacCode deleted successfully' : 'HsnSacCode not found', $result ? 200 : 404);
    }
}
