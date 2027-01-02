<?php

namespace App\Modules\TransactionModules\v1\VoucherParty\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TransactionModules\v1\VoucherParty\Facades\VoucherPartyFacade;
use App\Modules\TransactionModules\v1\VoucherParty\Requests\VoucherPartyRequest;
use App\Modules\TransactionModules\v1\VoucherParty\Resources\VoucherPartyCollection;
use App\Modules\TransactionModules\v1\VoucherParty\Resources\VoucherPartyResource;
use App\Traits\ApiResponseTrait;

class VoucherPartyController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = VoucherPartyFacade::getAll();

        return new VoucherPartyCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = VoucherPartyFacade::getById($id);

        return new VoucherPartyResource($data);
    }

    public function store(VoucherPartyRequest $request): SuccessResource
    {
        $data = VoucherPartyFacade::store($request->validated());

        return new VoucherPartyResource($data, $messages = 'VoucherParty created successfully');
    }

    public function update(VoucherPartyRequest $request, string $id): SuccessResource
    {
        $data = VoucherPartyFacade::update($request->validated(), $id);

        return new VoucherPartyResource($data, $messages = 'VoucherParty updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = VoucherPartyFacade::delete($id);

        return new SuccessResource(null, $result ? 'VoucherParty deleted successfully' : 'VoucherParty not found', $result ? 200 : 404);
    }
}
