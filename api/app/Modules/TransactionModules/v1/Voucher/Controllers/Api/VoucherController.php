<?php

namespace App\Modules\TransactionModules\v1\Voucher\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TransactionModules\v1\Voucher\Facades\VoucherFacade;
use App\Modules\TransactionModules\v1\Voucher\Requests\VoucherRequest;
use App\Modules\TransactionModules\v1\Voucher\Resources\VoucherCollection;
use App\Modules\TransactionModules\v1\Voucher\Resources\VoucherPrintResource;
use App\Modules\TransactionModules\v1\Voucher\Resources\VoucherResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request): SuccessCollection
    {
        $data = $request->filled('voucherTypeId')
            ? VoucherFacade::getByVoucherType((string) $request->query('voucherTypeId'))
            : ($request->filled('module')
                ? VoucherFacade::getByModule((string) $request->query('module'))
                : VoucherFacade::getAll());

        return new VoucherCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = VoucherFacade::getById($id);

        return new VoucherResource($data);
    }

    public function store(VoucherRequest $request): SuccessResource
    {

        $data = VoucherFacade::store($request->validated());

        return new VoucherResource($data, $messages = 'Voucher created successfully');
    }

    public function update(VoucherRequest $request, string $id): SuccessResource
    {
        // dd($id, $request->validated());
        $data = VoucherFacade::update($request->validated(), $id);

        return new VoucherResource($data, $messages = 'Voucher updated successfully');
    }

    public function openingStockVoucherType(): SuccessResource
    {
        return new SuccessResource(VoucherFacade::getOpeningStockVoucherType(), 'Opening stock voucher type retrieved successfully');
    }

    public function openingStockStatus(): SuccessResource
    {
        return new SuccessResource(VoucherFacade::getOpeningStockStatus(), 'Opening stock status retrieved successfully');
    }

    public function previousYearClosingStock(): SuccessResource
    {
        return new SuccessResource(VoucherFacade::getPreviousYearClosingStock(), 'Previous year closing stock retrieved successfully');
    }

    public function stockMovements(Request $request): SuccessCollection
    {
        $filters = $request->only(['voucher_type_id', 'voucher_code', 'from', 'to', 'stock_item_id', 'limit']);

        return new SuccessCollection(VoucherFacade::stockMovements($filters));
    }

    public function destroy(string $id): SuccessResource
    {
        $result = VoucherFacade::delete($id);

        return new SuccessResource(null, $result ? 'Voucher deleted successfully' : 'Voucher not found', $result ? 200 : 404);
    }

    public function print(string $id): SuccessResource
    {
        $data = VoucherFacade::getById($id);

        return new VoucherPrintResource($data);
    }
}
