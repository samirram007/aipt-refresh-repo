<?php

namespace App\Modules\BaseModules\v1\AccountLedger\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\AccountLedger\Facades\AccountLedgerFacade;
use App\Modules\BaseModules\v1\AccountLedger\Requests\AccountLedgerRequest;
use App\Modules\BaseModules\v1\AccountLedger\Resources\AccountLedgerCollection;
use App\Modules\BaseModules\v1\AccountLedger\Resources\AccountLedgerResource;
use App\Modules\BaseModules\v1\AccountLedger\Resources\LedgerBalanceResource;
use App\Traits\ApiResponseTrait;

class AccountLedgerController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = AccountLedgerFacade::getAll();

        return new AccountLedgerCollection($data);
    }

    public function show(string $id): ?SuccessResource
    {
        $data = AccountLedgerFacade::getById($id);

        return
            new AccountLedgerResource(
                $data,
                $message = 'AccountLedger retrieved successfully'
            );

    }

    public function store(AccountLedgerRequest $request): SuccessResource
    {
        $data = AccountLedgerFacade::store($request->validated());

        return
            new AccountLedgerResource(
                $data,
                $message = 'AccountLedger created successfully',
            );
    }

    public function update(AccountLedgerRequest $request, string $id): SuccessResource
    {
        // dd($request->all());

        $data = AccountLedgerFacade::update($request->validated(), $id);

        return new AccountLedgerResource($data, $message = 'AccountLedger updated successfully');

    }

    public function destroy(string $id): SuccessResource
    {
        $result = AccountLedgerFacade::delete($id);

        return new SuccessResource(null, $result ? 'AccountLedger deleted successfully' : 'AccountLedger not found', $result ? 200 : 404);
    }

    public function ledger_balance(string $id): ?SuccessResource
    {
        $data = AccountLedgerFacade::getLedgerBalance($id);

        // dd($data);
        return
            new LedgerBalanceResource(
                (object) $data,
                'AccountLedger Balance retrieved successfully'
            );

    }

    public function purchase_ledgers(): SuccessCollection
    {
        $data = AccountLedgerFacade::getPurchaseLedgers();

        return new AccountLedgerCollection($data);
    }

    public function sale_ledgers(): SuccessCollection
    {
        $data = AccountLedgerFacade::getSaleLedgers();

        return new AccountLedgerCollection($data);
    }

    public function supplier_ledgers(): SuccessCollection
    {
        $data = AccountLedgerFacade::getSupplierLedgers();

        return new AccountLedgerCollection($data);
    }

    public function distributor_ledgers(): SuccessCollection
    {
        $data = AccountLedgerFacade::getDistributorLedgers();

        return new AccountLedgerCollection($data);
    }

    public function stock_in_hand_ledgers(): SuccessCollection
    {
        $data = AccountLedgerFacade::getStockInHandLedgers();

        return new AccountLedgerCollection($data);
    }
}
