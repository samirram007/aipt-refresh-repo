<?php

namespace App\Modules\TransactionModules\v1\VoucherReference\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TransactionModules\v1\VoucherReference\Facades\VoucherReferenceFacade;
use App\Modules\TransactionModules\v1\VoucherReference\Requests\VoucherReferenceRequest;
use App\Modules\TransactionModules\v1\VoucherReference\Resources\VoucherReferenceCollection;
use App\Modules\TransactionModules\v1\VoucherReference\Resources\VoucherReferenceResource;
use App\Traits\ApiResponseTrait;

class VoucherReferenceController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = VoucherReferenceFacade::getAll();

        return new VoucherReferenceCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = VoucherReferenceFacade::getById($id);

        return new VoucherReferenceResource($data);
    }

    public function store(VoucherReferenceRequest $request): SuccessResource
    {
        $data = VoucherReferenceFacade::store($request->validated());

        return new VoucherReferenceResource($data, $messages = 'VoucherReference created successfully');
    }

    public function update(VoucherReferenceRequest $request, string $id): SuccessResource
    {
        $data = VoucherReferenceFacade::update($request->validated(), $id);

        return new VoucherReferenceResource($data, $messages = 'VoucherReference updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = VoucherReferenceFacade::delete($id);

        return new SuccessResource(null, $result ? 'VoucherReference deleted successfully' : 'VoucherReference not found', $result ? 200 : 404);
    }
}
