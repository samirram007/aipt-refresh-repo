<?php

namespace App\Modules\BaseModules\v1\AccountNature\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\AccountNature\Facades\AccountNatureFacade;
use App\Modules\BaseModules\v1\AccountNature\Requests\AccountNatureRequest;
use App\Modules\BaseModules\v1\AccountNature\Resources\AccountNatureCollection;
use App\Modules\BaseModules\v1\AccountNature\Resources\AccountNatureResource;
use App\Traits\ApiResponseTrait;

class AccountNatureController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = AccountNatureFacade::getAll();
        // dd(new AccountNatureCollection($data));

        return new AccountNatureCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = AccountNatureFacade::getById($id);

        return new AccountNatureResource($data, $message = 'AccountNature retrieved successfully');
    }

    public function store(AccountNatureRequest $request): SuccessResource
    {
        $data = AccountNatureFacade::store($request->validated());

        return new AccountNatureResource($data, $message = 'AccountNature create successfully');

    }

    public function update(AccountNatureRequest $request, string $id): SuccessResource
    {
        $data = AccountNatureFacade::update($request->validated(), $id);

        return new AccountNatureResource($data, $message = 'AccountNature updated successfully');

    }

    public function destroy(string $id): SuccessResource
    {
        $result = AccountNatureFacade::delete($id);

        return new SuccessResource(null, $result ? 'AccountNature deleted successfully' : 'AccountNature not found', $result ? 200 : 404);
    }
}
