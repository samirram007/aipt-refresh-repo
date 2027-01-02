<?php

namespace App\Modules\BaseModules\v1\AccountGroup\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\AccountGroup\Facades\AccountGroupFacade;
use App\Modules\BaseModules\v1\AccountGroup\Requests\AccountGroupRequest;
use App\Modules\BaseModules\v1\AccountGroup\Resources\AccountGroupCollection;
use App\Modules\BaseModules\v1\AccountGroup\Resources\AccountGroupResource;
use App\Traits\ApiResponseTrait;

class AccountGroupController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {

        $data = AccountGroupFacade::getAll();

        return new AccountGroupCollection($data);
    }

    public function show(string $id): ?SuccessResource
    {
        $data = AccountGroupFacade::getById($id);

        // dd($data);
        return new AccountGroupResource($data, $message = 'AccountGroup retrieved successfully');
    }

    public function store(AccountGroupRequest $request): SuccessResource
    {
        $data = AccountGroupFacade::store($request->validated());

        return
            new AccountGroupResource(
                $data,
                $message = 'AccountGroup created successfully',
            );
    }

    public function update(AccountGroupRequest $request, string $id): SuccessResource
    {

        $data = AccountGroupFacade::update($request->validated(), $id);

        return new AccountGroupResource($data, $message = 'AccountGroup updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = AccountGroupFacade::delete($id);

        return new SuccessResource(null, $result ? 'AccountGroup deleted successfully' : 'AccountGroup not found', $result ? 200 : 404);
    }

    public function current_liability_groups(): SuccessCollection
    {

        $data = AccountGroupFacade::getCurrentLiabilityGroups();

        return new AccountGroupCollection($data);
    }
}
