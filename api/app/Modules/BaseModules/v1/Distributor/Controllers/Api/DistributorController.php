<?php

namespace App\Modules\BaseModules\v1\Distributor\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\Distributor\Facades\DistributorFacade;
use App\Modules\BaseModules\v1\Distributor\Requests\DistributorRequest;
use App\Modules\BaseModules\v1\Distributor\Resources\DistributorCollection;
use App\Modules\BaseModules\v1\Distributor\Resources\DistributorResource;
use App\Traits\ApiResponseTrait;

class DistributorController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = DistributorFacade::getAll();

        return new DistributorCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = DistributorFacade::getById($id);

        return new DistributorResource($data);
    }

    public function store(DistributorRequest $request): SuccessResource
    {
        $data = DistributorFacade::store($request->validated());

        return new DistributorResource($data, $messages = 'Distributor created successfully');
    }

    public function update(DistributorRequest $request, string $id): SuccessResource
    {
        // dd($request->validated());
        $data = DistributorFacade::update($request->validated(), $id);

        return new DistributorResource($data, $messages = 'Distributor updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = DistributorFacade::delete($id);

        return new SuccessResource(null, $result ? 'Distributor deleted successfully' : 'Distributor not found', $result ? 200 : 404);
    }
}
