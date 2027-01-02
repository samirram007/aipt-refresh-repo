<?php

namespace App\Modules\TransactionModules\v1\Distribution\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Modules\TransactionModules\v1\Distribution\Exceptions\CreditLimitExceededException;
use App\Modules\TransactionModules\v1\Distribution\Facades\BatchFacade;
use App\Modules\TransactionModules\v1\Distribution\Facades\CreditControlFacade;
use App\Modules\TransactionModules\v1\Distribution\Facades\DistributionRepositoryFacade;
use App\Modules\TransactionModules\v1\Distribution\Facades\FulfillmentFacade;
use App\Modules\TransactionModules\v1\Distribution\Facades\PricingFacade;
use App\Services\AuditLogger;
use App\Support\AuditContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class DistributionController extends Controller
{
    public function batches(Request $request, string $id): JsonResponse
    {
        return $this->ok(BatchFacade::availableBatches(
            $id,
            $request->query('storageUnitId', $request->query('storage_unit_id')),
            $request->query('asOfDate', $request->query('as_of_date')),
            (bool) $request->query('includeExpired', $request->query('include_expired', false)),
        ));
    }

    public function autoAllocate(Request $request): JsonResponse
    {
        try {
            return $this->ok(BatchFacade::autoAllocate($request->all()));
        } catch (RuntimeException $e) {
            return response()->json(['status' => false, 'code' => 422, 'message' => $e->getMessage()], 422);
        }
    }

    public function expiryDashboard(Request $request): JsonResponse
    {
        return $this->ok(BatchFacade::expiryDashboard($request->query('storageUnitId', $request->query('storage_unit_id'))));
    }

    public function itemBatches(): JsonResponse
    {
        return $this->ok(DistributionRepositoryFacade::itemBatches());
    }

    public function storeItemBatch(Request $request): JsonResponse
    {
        $record = DistributionRepositoryFacade::createItemBatch($this->mapBatch($request->all(), $this->ctx($request)->companyId));
        $this->auditMaster($request, 'ITEM_BATCH', $record->id, 'CREATE', null, $record->toArray());

        return $this->ok($record, 'Item batch created.', 201);
    }

    public function updateItemBatch(Request $request, string $id): JsonResponse
    {
        $record = DistributionRepositoryFacade::findItemBatch($id);
        $before = $record->toArray();
        $updated = DistributionRepositoryFacade::updateItemBatch($id, $this->mapBatch($request->all(), $record->company_id, false));
        $this->auditMaster($request, 'ITEM_BATCH', $record->id, 'UPDATE', $before, $updated->toArray());

        return $this->ok($updated, 'Item batch updated.');
    }

    public function calculateLine(Request $request): JsonResponse
    {
        return $this->ok(PricingFacade::calculateLine($request->all()));
    }

    public function priceLists(): JsonResponse
    {
        return $this->ok(DistributionRepositoryFacade::priceLists());
    }

    public function storePriceList(Request $request): JsonResponse
    {
        $request->validate(['name' => ['required', 'string'], 'effectiveFrom' => ['sometimes', 'date'], 'effective_from' => ['sometimes', 'date']]);
        $record = DistributionRepositoryFacade::createPriceList([
            'company_id' => $request->input('companyId', $this->ctx($request)->companyId),
            'name' => (string) $request->input('name'),
            'effective_from' => $request->input('effectiveFrom', $request->input('effective_from', now()->toDateString())),
            'is_active' => (bool) $request->input('isActive', $request->input('is_active', true)),
        ]);
        $this->auditMaster($request, 'PRICE_LIST', $record->id, 'CREATE', null, $record->toArray());

        return $this->ok($record, 'Price list created.', 201);
    }

    public function updatePriceList(Request $request, string $id): JsonResponse
    {
        $record = DistributionRepositoryFacade::findPriceList($id);
        $before = $record->toArray();
        $updated = DistributionRepositoryFacade::updatePriceList($id, array_filter([
            'name' => $request->input('name'),
            'effective_from' => $request->input('effectiveFrom', $request->input('effective_from')),
            'is_active' => $request->has('isActive') || $request->has('is_active') ? (bool) $request->input('isActive', $request->input('is_active')) : null,
        ], fn ($v) => $v !== null));
        $this->auditMaster($request, 'PRICE_LIST', $record->id, 'UPDATE', $before, $updated->toArray());

        return $this->ok($updated, 'Price list updated.');
    }

    public function priceListItems(Request $request): JsonResponse
    {
        $listId = $request->query('priceListId', $request->query('price_list_id'));

        return $this->ok(DistributionRepositoryFacade::priceListItems($listId ? (string) $listId : null));
    }

    public function storePriceListItem(Request $request): JsonResponse
    {
        $record = DistributionRepositoryFacade::createPriceListItem($this->mapPriceListItem($request->all()));
        $this->auditMaster($request, 'PRICE_LIST_ITEM', $record->id, 'CREATE', null, $record->toArray());

        return $this->ok($record, 'Price list item created.', 201);
    }

    public function updatePriceListItem(Request $request, string $id): JsonResponse
    {
        $record = DistributionRepositoryFacade::findPriceListItem($id);
        $before = $record->toArray();
        $updated = DistributionRepositoryFacade::updatePriceListItem($id, $this->mapPriceListItem($request->all(), false));
        $this->auditMaster($request, 'PRICE_LIST_ITEM', $record->id, 'UPDATE', $before, $updated->toArray());

        return $this->ok($updated, 'Price list item updated.');
    }

    public function tradeSchemes(): JsonResponse
    {
        return $this->ok(DistributionRepositoryFacade::tradeSchemes());
    }

    public function storeTradeScheme(Request $request): JsonResponse
    {
        $rules = [];
        if (is_array($request->input('rules'))) {
            foreach ($request->input('rules') as $rule) {
                if (is_array($rule)) {
                    $rules[] = $this->mapSchemeRule($rule, '');
                }
            }
        }
        $record = DistributionRepositoryFacade::createTradeScheme($this->mapScheme($request->all(), $this->ctx($request)->companyId), $rules);
        $this->auditMaster($request, 'TRADE_SCHEME', $record->id, 'CREATE', null, $record->load('rules')->toArray());

        return $this->ok($record, 'Trade scheme created.', 201);
    }

    public function updateTradeScheme(Request $request, string $id): JsonResponse
    {
        $record = DistributionRepositoryFacade::findTradeScheme($id);
        $before = $record->load('rules')->toArray();
        $updated = DistributionRepositoryFacade::updateTradeScheme($id, $this->mapScheme($request->all(), $record->company_id, false));
        $this->auditMaster($request, 'TRADE_SCHEME', $record->id, 'UPDATE', $before, $updated->load('rules')->toArray());

        return $this->ok($updated->load('rules'), 'Trade scheme updated.');
    }

    public function storeTradeSchemeRule(Request $request, string $id): JsonResponse
    {
        $scheme = DistributionRepositoryFacade::findTradeScheme($id);
        $record = DistributionRepositoryFacade::createTradeSchemeRule((string) $scheme->id, array_merge($this->mapSchemeRule($request->all(), (string) $scheme->id)));
        $this->auditMaster($request, 'TRADE_SCHEME_RULE', $record->id, 'CREATE', null, $record->toArray());

        return $this->ok($record, 'Trade scheme rule created.', 201);
    }

    public function territories(): JsonResponse
    {
        return $this->ok(DistributionRepositoryFacade::territories());
    }

    public function storeTerritory(Request $request): JsonResponse
    {
        $record = DistributionRepositoryFacade::createTerritory([
            'company_id' => $request->input('companyId', $this->ctx($request)->companyId),
            'parent_id' => $request->input('parentId', $request->input('parent_id')),
            'name' => (string) $request->input('name'),
            'level_type' => strtoupper((string) $request->input('levelType', $request->input('level_type', 'CITY'))),
        ]);
        $this->auditMaster($request, 'TERRITORY', $record->id, 'CREATE', null, $record->toArray());

        return $this->ok($record, 'Territory created.', 201);
    }

    public function salespersons(): JsonResponse
    {
        return $this->ok(DistributionRepositoryFacade::salespersons());
    }

    public function storeSalesperson(Request $request): JsonResponse
    {
        $record = DistributionRepositoryFacade::createSalesperson([
            'company_id' => $request->input('companyId', $this->ctx($request)->companyId),
            'user_id' => $request->input('userId', $request->input('user_id')),
            'name' => (string) $request->input('name'),
            'phone' => $request->input('phone'),
            'territory_id' => $request->input('territoryId', $request->input('territory_id')),
            'is_active' => (bool) $request->input('isActive', $request->input('is_active', true)),
        ]);
        $this->auditMaster($request, 'SALESPERSON', $record->id, 'CREATE', null, $record->toArray());

        return $this->ok($record, 'Salesperson created.', 201);
    }

    public function partyProfiles(): JsonResponse
    {
        return $this->ok(DistributionRepositoryFacade::partyProfiles());
    }

    public function storePartyProfile(Request $request): JsonResponse
    {
        $record = DistributionRepositoryFacade::upsertPartyProfile(
            $request->input('accountLedgerId', $request->input('account_ledger_id')),
            $this->mapPartyProfile($request->all()),
        );
        $this->auditMaster($request, 'PARTY_DISTRIBUTION_PROFILE', $record->id, 'CREATE', null, $record->toArray());

        return $this->ok($record, 'Party distribution profile saved.', 201);
    }

    public function updatePartyProfile(Request $request, string $id): JsonResponse
    {
        $record = DistributionRepositoryFacade::findPartyProfile($id);
        $before = $record->toArray();
        $updated = DistributionRepositoryFacade::updatePartyProfile($id, $this->mapPartyProfile($request->all()));
        $this->auditMaster($request, 'PARTY_DISTRIBUTION_PROFILE', $record->id, 'UPDATE', $before, $updated->toArray());

        return $this->ok($updated, 'Party distribution profile updated.');
    }

    public function pendingFulfillment(Request $request): JsonResponse
    {
        return $this->ok(FulfillmentFacade::pending(
            $request->query('partyLedgerId', $request->query('party_ledger_id')),
            (string) $request->query('sourceCategory', $request->query('source_category', 'SALES_ORDER')),
            $request->query('companyId', $this->ctx($request)->companyId),
        ));
    }

    public function recordFulfillment(Request $request, string $targetVoucherId): JsonResponse
    {
        $request->validate([
            'sourceVoucherId' => ['sometimes', 'string'],
            'source_voucher_id' => ['sometimes', 'string'],
            'items' => ['required', 'array', 'min:1'],
        ]);
        $sourceVoucherId = $request->input('sourceVoucherId', $request->input('source_voucher_id'));
        $created = FulfillmentFacade::recordFulfillment(
            (string) $sourceVoucherId,
            $targetVoucherId,
            $request->input('items'),
            (string) $request->input('referenceType', $request->input('reference_type', 'SALES_ORDER')),
        );

        return $this->ok($created, 'Fulfillment recorded.', 201);
    }

    public function checkCredit(Request $request): JsonResponse
    {
        try {
            $result = CreditControlFacade::check(
                (string) $request->input('partyLedgerId', $request->input('party_ledger_id')),
                (string) $request->input('voucherDate', $request->input('voucher_date', now()->toDateString())),
                (float) $request->input('amount', 0),
                (bool) $request->input('overrideCreditLimit', $request->input('override_credit_limit', false)),
                $this->ctx($request),
            );

            return $this->ok($result);
        } catch (CreditLimitExceededException $e) {
            return response()->json([
                'status' => false,
                'code' => 422,
                'message' => 'Credit limit exceeded.',
                'errors' => $e->context,
                'data' => $e->context,
            ], 422);
        }
    }

    private function ctx(Request $request): AuditContext
    {
        return $request->attributes->get('audit_context') ?? AuditContext::fromRequest($request);
    }

    private function auditMaster(Request $request, string $type, string $id, string $action, ?array $old, ?array $new): void
    {
        AuditLogger::log('DISTRIBUTION', $type, $id, $action, $this->ctx($request), null, $old, $new);
    }

    private function mapBatch(array $input, ?string $companyId, bool $withCompany = true): array
    {
        $data = [
            'stock_item_id' => $input['stockItemId'] ?? $input['stock_item_id'] ?? null,
            'batch_no' => $input['batchNo'] ?? $input['batch_no'] ?? null,
            'mfg_date' => $input['mfgDate'] ?? $input['mfg_date'] ?? null,
            'expiry_date' => $input['expiryDate'] ?? $input['expiry_date'] ?? null,
            'mrp' => (float) ($input['mrp'] ?? 0),
            'purchase_rate' => (float) ($input['purchaseRate'] ?? $input['purchase_rate'] ?? 0),
            'sale_rate' => (float) ($input['saleRate'] ?? $input['sale_rate'] ?? 0),
            'is_active' => (bool) ($input['isActive'] ?? $input['is_active'] ?? true),
        ];
        if ($withCompany) {
            $data['company_id'] = $input['companyId'] ?? $input['company_id'] ?? $companyId;
        }

        return $data;
    }

    private function mapPriceListItem(array $input, bool $withList = true): array
    {
        $data = [
            'stock_item_id' => $input['stockItemId'] ?? $input['stock_item_id'] ?? null,
            'min_qty' => (float) ($input['minQty'] ?? $input['min_qty'] ?? 0),
            'max_qty' => ($input['maxQty'] ?? $input['max_qty'] ?? null) !== null ? (float) ($input['maxQty'] ?? $input['max_qty']) : null,
            'rate' => (float) ($input['rate'] ?? 0),
            'discount_percent' => (float) ($input['discountPercent'] ?? $input['discount_percent'] ?? 0),
        ];
        if ($withList) {
            $data['price_list_id'] = $input['priceListId'] ?? $input['price_list_id'] ?? null;
        }

        return $data;
    }

    private function mapScheme(array $input, ?string $companyId, bool $withCompany = true): array
    {
        $data = [
            'name' => $input['name'] ?? null,
            'scheme_type' => strtoupper((string) ($input['schemeType'] ?? $input['scheme_type'] ?? 'BUY_X_GET_Y_FREE')),
            'valid_from' => $input['validFrom'] ?? $input['valid_from'] ?? now()->toDateString(),
            'valid_to' => $input['validTo'] ?? $input['valid_to'] ?? now()->addMonth()->toDateString(),
            'price_list_id' => $input['priceListId'] ?? $input['price_list_id'] ?? null,
            'territory_id' => $input['territoryId'] ?? $input['territory_id'] ?? null,
            'is_active' => (bool) ($input['isActive'] ?? $input['is_active'] ?? true),
        ];
        if ($withCompany) {
            $data['company_id'] = $input['companyId'] ?? $input['company_id'] ?? $companyId;
        }

        return $data;
    }

    private function mapSchemeRule(array $input, string $schemeId): array
    {
        return [
            'scheme_id' => $schemeId,
            'trigger_item_id' => $input['triggerItemId'] ?? $input['trigger_item_id'] ?? null,
            'min_qty' => (float) ($input['minQty'] ?? $input['min_qty'] ?? 0),
            'free_item_id' => $input['freeItemId'] ?? $input['free_item_id'] ?? null,
            'free_qty' => (float) ($input['freeQty'] ?? $input['free_qty'] ?? 0),
            'discount_percent' => (float) ($input['discountPercent'] ?? $input['discount_percent'] ?? 0),
            'discount_amount' => (float) ($input['discountAmount'] ?? $input['discount_amount'] ?? 0),
        ];
    }

    private function mapPartyProfile(array $input): array
    {
        return [
            'price_list_id' => $input['priceListId'] ?? $input['price_list_id'] ?? null,
            'territory_id' => $input['territoryId'] ?? $input['territory_id'] ?? null,
            'salesperson_id' => $input['salespersonId'] ?? $input['salesperson_id'] ?? null,
            'beat_day' => isset($input['beatDay']) ? strtoupper((string) $input['beatDay']) : (isset($input['beat_day']) ? strtoupper((string) $input['beat_day']) : null),
            'credit_limit' => (float) ($input['creditLimit'] ?? $input['credit_limit'] ?? 0),
            'credit_days' => (int) ($input['creditDays'] ?? $input['credit_days'] ?? 0),
            'block_on_credit_exceed' => (bool) ($input['blockOnCreditExceed'] ?? $input['block_on_credit_exceed'] ?? true),
        ];
    }

    private function ok(mixed $data, string $message = 'OK', int $code = 200): JsonResponse
    {
        return response()->json(['status' => true, 'code' => $code, 'message' => $message, 'data' => $data], $code);
    }
}
