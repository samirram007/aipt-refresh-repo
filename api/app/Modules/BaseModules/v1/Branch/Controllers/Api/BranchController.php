<?php

namespace App\Modules\BaseModules\v1\Branch\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\Branch\Facades\BranchFacade;
use App\Modules\BaseModules\v1\Branch\Requests\BranchRequest;
use App\Modules\BaseModules\v1\Branch\Resources\BranchCollection;
use App\Modules\BaseModules\v1\Branch\Resources\BranchResource;
use App\Traits\ApiResponseTrait;

class BranchController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = BranchFacade::getAll();

        return new BranchCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = BranchFacade::getById($id);

        return new BranchResource($data);
    }

    public function store(BranchRequest $request): SuccessResource
    {
        $data = BranchFacade::store($request->validated());

        return new BranchResource($data, $messages = 'Branch created successfully');
    }

    public function update(BranchRequest $request, string $id): SuccessResource
    {
        $data = BranchFacade::update($request->validated(), $id);

        return new BranchResource($data, $messages = 'Branch updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = BranchFacade::delete($id);

        return new SuccessResource(null, $result ? 'Branch deleted successfully' : 'Branch not found', $result ? 200 : 404);
    }
}
