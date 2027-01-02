<?php

namespace App\Modules\TransactionModules\v1\VoucherEntry\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TransactionModules\v1\VoucherEntry\Facades\VoucherEntryFacade;
use App\Modules\TransactionModules\v1\VoucherEntry\Requests\VoucherEntryRequest;
use App\Modules\TransactionModules\v1\VoucherEntry\Resources\VoucherEntryCollection;
use App\Modules\TransactionModules\v1\VoucherEntry\Resources\VoucherEntryResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class VoucherEntryController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request): SuccessCollection
    {
        $voucherId = $request->query('voucher_id', $request->query('voucherId'));

        $data = $voucherId
            ? VoucherEntryFacade::getByVoucherId((string) $voucherId)
            : VoucherEntryFacade::getAll();

        return new VoucherEntryCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = VoucherEntryFacade::getById($id);

        return new VoucherEntryResource($data);
    }

    public function store(VoucherEntryRequest $request): SuccessResource
    {
        $data = VoucherEntryFacade::store($request->validated());

        return new VoucherEntryResource($data, $messages = 'VoucherEntry created successfully');
    }

    public function update(VoucherEntryRequest $request, string $id): SuccessResource
    {
        $data = VoucherEntryFacade::update($request->validated(), $id);

        return new VoucherEntryResource($data, $messages = 'VoucherEntry updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = VoucherEntryFacade::delete($id);

        return new SuccessResource(null, $result ? 'VoucherEntry deleted successfully' : 'VoucherEntry not found', $result ? 200 : 404);
    }

    public function balance(Request $request): SuccessResource
    {
        $voucherId = (string) $request->query('voucher_id', $request->query('voucherId', ''));

        if ($voucherId === '') {
            throw ValidationException::withMessages([
                'voucher_id' => 'The voucher_id query parameter is required.',
            ]);
        }

        $data = VoucherEntryFacade::getVoucherBalance($voucherId);

        return new SuccessResource($data, 'Voucher entry balance retrieved successfully');
    }
}
