<?php

namespace App\Modules\TenantModules\v1\AccountLedger\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\AccountGroup\Resources\AccountGroupResource;
use App\Modules\TenantModules\v1\AccountLedger\Contracts\AccountLedgerServiceInterface;
use App\Modules\TenantModules\v1\AccountLedger\Requests\AccountLedgerRequest;
use App\Modules\TenantModules\v1\AccountLedger\Resources\AccountLedgerCollection;
use App\Modules\TenantModules\v1\AccountLedger\Resources\AccountLedgerResource;
use App\Modules\TenantModules\v1\AccountLedger\Resources\LedgerBalanceResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class AccountLedgerController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected AccountLedgerServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new AccountLedgerCollection($data);
    }

    public function show(string $id): ?SuccessResource
    {
        $data = $this->service->getById($id);

        return
            new AccountLedgerResource(
                $data,
                $message = 'AccountLedger retrieved successfully'
            );

    }

    public function store(AccountLedgerRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return
            new AccountGroupResource(
                $data,
                $message = 'AccountLedger created successfully',
            );
    }

    public function update(AccountLedgerRequest $request, string $id): SuccessResource
    {
        // dd($request->all());

        $data = $this->service->update($request->validated(), $id);

        return new AccountLedgerResource($data, $message = 'AccountLedger updated successfully');

    }

    public function destroy(string $id): JsonResponse
    {
        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'AccountLedger deleted successfully' : 'AccountLedger not found',
        ]);

    }

    public function ledger_balance(string $id): ?SuccessResource
    {
        $data = $this->service->getLedgerBalance($id);

        // dd($data);
        return
            new LedgerBalanceResource(
                (object) $data,
                'AccountLedger Balance retrieved successfully'
            );

    }

    public function purchase_ledgers(): SuccessCollection
    {
        $data = $this->service->getPurchaseLedgers();

        return new AccountLedgerCollection($data);
    }

    public function sale_ledgers(): SuccessCollection
    {
        $data = $this->service->getSaleLedgers();

        return new AccountLedgerCollection($data);
    }

    public function supplier_ledgers(): SuccessCollection
    {
        $data = $this->service->getSupplierLedgers();

        return new AccountLedgerCollection($data);
    }

    public function distributor_ledgers(): SuccessCollection
    {
        $data = $this->service->getDistributorLedgers();

        return new AccountLedgerCollection($data);
    }

    public function stock_in_hand_ledgers(): SuccessCollection
    {
        $data = $this->service->getStockInHandLedgers();

        return new AccountLedgerCollection($data);
    }
}
