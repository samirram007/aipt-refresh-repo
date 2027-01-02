<?php

namespace App\Modules\TransactionModules\v1\VoucherNo\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TransactionModules\v1\VoucherNo\Facades\VoucherNoFacade;
use App\Modules\TransactionModules\v1\VoucherNo\Requests\VoucherNoRequest;
use App\Modules\TransactionModules\v1\VoucherNo\Resources\VoucherNoCollection;
use App\Modules\TransactionModules\v1\VoucherNo\Resources\VoucherNoResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class VoucherNoController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = VoucherNoFacade::getAll();

        return new VoucherNoCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = VoucherNoFacade::getById($id);

        return new VoucherNoResource($data);
    }

    public function store(VoucherNoRequest $request): SuccessResource
    {
        $data = VoucherNoFacade::store($request->validated());

        return new VoucherNoResource($data, $messages = 'VoucherNo created successfully');
    }

    public function update(VoucherNoRequest $request, string $id): SuccessResource
    {
        $data = VoucherNoFacade::update($request->validated(), $id);

        return new VoucherNoResource($data, $messages = 'VoucherNo updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = VoucherNoFacade::delete($id);

        return new SuccessResource(null, $result ? 'VoucherNo deleted successfully' : 'VoucherNo not found', $result ? 200 : 404);
    }

    public function getVoucherNo(VoucherNoRequest $request): JsonResponse
    {
        $voucher_type_id = $request->input('voucher_type_id');
        $company_id = $request->input('company_id');
        $fiscal_year_id = $request->input('fiscal_year_id');
        $branch_id = $request->input('branch_id');

        $voucher_no = VoucherNoFacade::getVoucherNo($voucher_type_id, $company_id, $fiscal_year_id, $branch_id);

        return new JsonResponse([
            'status' => true,
            'code' => 200,
            'message' => 'Voucher number retrieved successfully',
            'data' => [
                'voucher_no' => $voucher_no,
            ],
        ]);
    }
}
