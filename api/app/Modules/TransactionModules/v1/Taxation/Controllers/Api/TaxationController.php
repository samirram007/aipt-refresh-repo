<?php

namespace App\Modules\TransactionModules\v1\Taxation\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Modules\TransactionModules\v1\Taxation\Facades\GstCalculatorFacade;
use App\Modules\TransactionModules\v1\Taxation\Facades\TaxationRepositoryFacade;
use App\Modules\TransactionModules\v1\Taxation\Facades\TdsTcsFacade;
use App\Services\AuditLogger;
use App\Support\AuditContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaxationController extends Controller
{
    private const ALIASES = [
        'company_id' => 'companyId',
        'branch_id' => 'branchId',
        'state_code' => 'stateCode',
        'registration_type' => 'registrationType',
        'tan_number' => 'tanNumber',
        'pan_number' => 'panNumber',
        'einvoice_enabled' => 'einvoiceEnabled',
        'ewaybill_enabled' => 'ewaybillEnabled',
        'ewaybill_threshold' => 'ewaybillThreshold',
        'effective_from' => 'effectiveFrom',
        'is_active' => 'isActive',
        'code_type' => 'codeType',
        'state_name' => 'stateName',
        'taxability_type' => 'taxabilityType',
        'min_unit_price' => 'minUnitPrice',
        'max_unit_price' => 'maxUnitPrice',
        'igst_rate' => 'igstRate',
        'cgst_rate' => 'cgstRate',
        'sgst_rate' => 'sgstRate',
        'cess_rate' => 'cessRate',
        'cess_flat_per_unit' => 'cessFlatPerUnit',
        'is_reverse_charge' => 'isReverseCharge',
        'stock_item_id' => 'stockItemId',
        'stock_group_id' => 'stockGroupId',
        'account_ledger_id' => 'accountLedgerId',
        'hsn_sac_id' => 'hsnSacId',
        'gst_registration_type' => 'gstRegistrationType',
        'is_tds_applicable' => 'isTdsApplicable',
        'default_tds_section_id' => 'defaultTdsSectionId',
        'lower_deduction_cert_no' => 'lowerDeductionCertNo',
        'lower_deduction_rate' => 'lowerDeductionRate',
        'lower_deduction_valid_to' => 'lowerDeductionValidTo',
        'is_tcs_applicable' => 'isTcsApplicable',
        'default_tcs_section_id' => 'defaultTcsSectionId',
        'is_transporter' => 'isTransporter',
        'transporter_id' => 'transporterId',
        'tax_component' => 'taxComponent',
        'rate_percent' => 'ratePercent',
        'tax_category' => 'taxCategory',
        'section_code' => 'sectionCode',
        'nature_of_payment' => 'natureOfPayment',
        'single_txn_threshold' => 'singleTxnThreshold',
        'annual_aggregate_threshold' => 'annualAggregateThreshold',
        'rate_with_pan' => 'rateWithPan',
        'rate_without_pan' => 'rateWithoutPan',
        'payable_ledger_id' => 'payableLedgerId',
        'receivable_ledger_id' => 'receivableLedgerId',
        'hsn_sac_code' => 'hsnSacCode',
        'place_of_supply_state_code' => 'placeOfSupplyStateCode',
        'voucher_category_code' => 'voucherCategoryCode',
        'voucher_date' => 'voucherDate',
        'party_ledger_id' => 'partyLedgerId',
        'taxable_amount' => 'taxableAmount',
        'taxable_value' => 'taxableValue',
    ];

    public function calculateGst(Request $request): JsonResponse
    {
        $input = $this->withAliases($request->all());
        $input['companyId'] = $input['companyId'] ?? $this->ctx($request)->companyId;

        return $this->ok(GstCalculatorFacade::calculate($input), 'GST calculated.');
    }

    public function calculateTds(Request $request): JsonResponse
    {
        $input = $this->withAliases($request->all());
        $input['companyId'] = $input['companyId'] ?? $this->ctx($request)->companyId;

        return $this->ok(TdsTcsFacade::calculate($input), 'TDS/TCS calculated.');
    }

    public function registrations(Request $request): JsonResponse
    {
        return $this->ok(TaxationRepositoryFacade::registrations($this->companyId($request)));
    }

    public function storeRegistration(Request $request): JsonResponse
    {
        $companyId = $this->companyId($request);
        $data = $this->validated($request, [
            'gstin' => ['required', 'string', 'max:15'],
            'stateCode' => ['sometimes', 'nullable', 'string', 'max:2'],
            'registrationType' => ['sometimes', 'in:REGULAR,COMPOSITION,UNREGISTERED,SEZ,OVERSEAS,DEEMED_EXPORT'],
            'tanNumber' => ['sometimes', 'nullable', 'string', 'max:10'],
            'panNumber' => ['sometimes', 'nullable', 'string', 'max:10'],
            'einvoiceEnabled' => ['sometimes', 'boolean'],
            'ewaybillEnabled' => ['sometimes', 'boolean'],
            'ewaybillThreshold' => ['sometimes', 'numeric', 'min:0'],
            'effectiveFrom' => ['sometimes', 'date'],
            'isActive' => ['sometimes', 'boolean'],
            'branchId' => ['sometimes', 'nullable', 'uuid'],
        ]);
        $record = TaxationRepositoryFacade::createRegistration($data, $companyId);
        $this->audit($request, 'GST_REGISTRATION', $record->id, 'CREATE', null, $record->toArray());

        return $this->ok($record, 'Registration created.', 201);
    }

    public function updateRegistration(Request $request, string $id): JsonResponse
    {
        $data = $this->validated($request, $this->registrationRules());
        $record = TaxationRepositoryFacade::updateRegistration($id, $data);
        $this->audit($request, 'GST_REGISTRATION', $record->id, 'UPDATE', null, $record->toArray());

        return $this->ok($record, 'Registration updated.');
    }

    public function deleteRegistration(Request $request, string $id): JsonResponse
    {
        TaxationRepositoryFacade::deleteRegistration($id);
        $this->audit($request, 'GST_REGISTRATION', $id, 'DELETE', null, null);

        return $this->ok(null, 'Registration deleted.');
    }

    public function hsnMasters(Request $request): JsonResponse
    {
        return $this->ok(TaxationRepositoryFacade::hsnMasters($this->companyId($request), $request->query('code')));
    }

    public function storeHsnMaster(Request $request): JsonResponse
    {
        $companyId = $this->companyId($request);
        $data = $this->validated($request, [
            'code' => ['required', 'string', 'max:8'],
            'codeType' => ['sometimes', 'in:HSN,SAC,hsn,sac'],
            'description' => ['required', 'string', 'max:255'],
            'isActive' => ['sometimes', 'boolean'],
        ]);
        $record = TaxationRepositoryFacade::saveHsn($data, $companyId);
        $this->audit($request, 'HSN_SAC', $record->id, 'CREATE', null, $record->toArray());

        return $this->ok($record, 'HSN/SAC saved.', 201);
    }

    public function updateHsnMaster(Request $request, string $id): JsonResponse
    {
        $data = $this->validated($request, [
            'code' => ['sometimes', 'required', 'string', 'max:8'],
            'codeType' => ['sometimes', 'in:HSN,SAC,hsn,sac'],
            'description' => ['sometimes', 'required', 'string', 'max:255'],
            'isActive' => ['sometimes', 'boolean'],
        ]);
        $record = TaxationRepositoryFacade::updateHsn($id, $data);
        $this->audit($request, 'HSN_SAC', $record->id, 'UPDATE', null, $record->toArray());

        return $this->ok($record, 'HSN/SAC updated.');
    }

    public function destroyHsnMaster(Request $request, string $id): JsonResponse
    {
        TaxationRepositoryFacade::deleteHsn($id);
        $this->audit($request, 'HSN_SAC', $id, 'DELETE', null, null);

        return $this->ok(null, 'HSN/SAC deleted.');
    }

    public function slabs(Request $request): JsonResponse
    {
        $filters = $request->only(['stockItemId', 'stockGroupId', 'accountLedgerId', 'hsnSacId']);

        return $this->ok(TaxationRepositoryFacade::slabs($this->companyId($request), $filters));
    }

    public function storeSlab(Request $request): JsonResponse
    {
        $companyId = $this->companyId($request);
        $data = $this->validated($request, $this->slabRules());
        $record = TaxationRepositoryFacade::createSlab($data, $companyId);
        $this->audit($request, 'GST_SLAB', $record->id, 'CREATE', null, $record->toArray());

        return $this->ok($record, 'GST slab created.', 201);
    }

    public function updateSlab(Request $request, string $id): JsonResponse
    {
        $data = $this->validated($request, $this->slabRules());
        $record = TaxationRepositoryFacade::updateSlab($id, $data);
        $this->audit($request, 'GST_SLAB', $record->id, 'UPDATE', null, $record->toArray());

        return $this->ok($record, 'GST slab updated.');
    }

    public function destroySlab(Request $request, string $id): JsonResponse
    {
        TaxationRepositoryFacade::deleteSlab($id);
        $this->audit($request, 'GST_SLAB', $id, 'DELETE', null, null);

        return $this->ok(null, 'GST slab deleted.');
    }

    public function partyProfiles(Request $request): JsonResponse
    {
        return $this->ok(TaxationRepositoryFacade::partyProfiles());
    }

    public function storePartyProfile(Request $request): JsonResponse
    {
        $data = $this->validated($request, $this->partyProfileRules());
        $record = TaxationRepositoryFacade::savePartyProfile($data);
        $this->audit($request, 'PARTY_TAX_PROFILE', $record->id, 'CREATE', null, $record->toArray());

        return $this->ok($record, 'Party tax profile saved.', 201);
    }

    public function updatePartyProfile(Request $request, string $id): JsonResponse
    {
        $data = $this->validated($request, $this->partyProfileRules(true));
        $record = TaxationRepositoryFacade::updatePartyProfile($id, $data);
        $this->audit($request, 'PARTY_TAX_PROFILE', $record->id, 'UPDATE', null, $record->toArray());

        return $this->ok($record, 'Party tax profile updated.');
    }

    public function destroyPartyProfile(Request $request, string $id): JsonResponse
    {
        TaxationRepositoryFacade::deletePartyProfile($id);
        $this->audit($request, 'PARTY_TAX_PROFILE', $id, 'DELETE', null, null);

        return $this->ok(null, 'Party tax profile deleted.');
    }

    public function ledgerMappings(Request $request): JsonResponse
    {
        return $this->ok(TaxationRepositoryFacade::ledgerMappings($this->companyId($request)));
    }

    public function storeLedgerMapping(Request $request): JsonResponse
    {
        $companyId = $this->companyId($request);
        $data = $this->validated($request, [
            'taxComponent' => ['required', 'string', 'max:40'],
            'direction' => ['required', 'in:INPUT,OUTPUT,RCM'],
            'ratePercent' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:100'],
            'accountLedgerId' => ['required', 'uuid', 'exists:account_ledgers,id'],
        ]);
        $record = TaxationRepositoryFacade::saveLedgerMapping($data, $companyId);
        $this->audit($request, 'TAX_LEDGER_MAPPING', $record->id, 'CREATE', null, $record->toArray());

        return $this->ok($record, 'Tax ledger mapping saved.', 201);
    }

    public function destroyLedgerMapping(Request $request, string $id): JsonResponse
    {
        TaxationRepositoryFacade::deleteLedgerMapping($id);
        $this->audit($request, 'TAX_LEDGER_MAPPING', $id, 'DELETE', null, null);

        return $this->ok(null, 'Tax ledger mapping deleted.');
    }

    public function tdsTcsSections(Request $request): JsonResponse
    {
        return $this->ok(TaxationRepositoryFacade::tdsSections($this->companyId($request)));
    }

    public function storeTdsTcsSection(Request $request): JsonResponse
    {
        $companyId = $this->companyId($request);
        $data = $this->validated($request, $this->sectionRules());
        $record = TaxationRepositoryFacade::createTdsSection($data, $companyId);
        $this->audit($request, 'TDS_TCS_SECTION', $record->id, 'CREATE', null, $record->toArray());

        return $this->ok($record, 'TDS/TCS section created.', 201);
    }

    public function updateTdsTcsSection(Request $request, string $id): JsonResponse
    {
        $data = $this->validated($request, $this->sectionRules(true));
        $record = TaxationRepositoryFacade::updateTdsSection($id, $data);
        $this->audit($request, 'TDS_TCS_SECTION', $record->id, 'UPDATE', null, $record->toArray());

        return $this->ok($record, 'TDS/TCS section updated.');
    }

    public function destroyTdsTcsSection(Request $request, string $id): JsonResponse
    {
        TaxationRepositoryFacade::deleteTdsSection($id);
        $this->audit($request, 'TDS_TCS_SECTION', $id, 'DELETE', null, null);

        return $this->ok(null, 'TDS/TCS section deleted.');
    }

    public function saveEinvoice(Request $request, string $voucherId): JsonResponse
    {
        $record = TaxationRepositoryFacade::saveEinvoice($voucherId, $this->withAliases($request->all()));
        $this->audit($request, 'EINVOICE', $voucherId, 'UPDATE', null, $record->toArray());

        return $this->ok($record, 'E-invoice metadata saved.');
    }

    public function saveEwaybill(Request $request, string $voucherId): JsonResponse
    {
        $record = TaxationRepositoryFacade::saveEwaybill($voucherId, $this->withAliases($request->all()));
        $this->audit($request, 'EWAYBILL', $voucherId, 'UPDATE', null, $record->toArray());

        return $this->ok($record, 'E-way bill metadata saved.');
    }

    public function compliance(string $voucherId): JsonResponse
    {
        return $this->ok(TaxationRepositoryFacade::compliance($voucherId));
    }

    private function registrationRules(): array
    {
        return [
            'gstin' => ['sometimes', 'required', 'string', 'max:15'],
            'stateCode' => ['sometimes', 'nullable', 'string', 'max:2'],
            'registrationType' => ['sometimes', 'in:REGULAR,COMPOSITION,UNREGISTERED,SEZ,OVERSEAS,DEEMED_EXPORT'],
            'tanNumber' => ['sometimes', 'nullable', 'string', 'max:10'],
            'panNumber' => ['sometimes', 'nullable', 'string', 'max:10'],
            'einvoiceEnabled' => ['sometimes', 'boolean'],
            'ewaybillEnabled' => ['sometimes', 'boolean'],
            'ewaybillThreshold' => ['sometimes', 'numeric', 'min:0'],
            'effectiveFrom' => ['sometimes', 'date'],
            'isActive' => ['sometimes', 'boolean'],
            'branchId' => ['sometimes', 'nullable', 'uuid'],
        ];
    }

    private function validated(Request $request, array $rules): array
    {
        $request->merge($this->withAliases($request->all()));

        return $request->validate($rules);
    }

    private function withAliases(array $payload): array
    {
        foreach (self::ALIASES as $snake => $camel) {
            if (! array_key_exists($camel, $payload) && array_key_exists($snake, $payload)) {
                $payload[$camel] = $payload[$snake];
            }
        }
        if (isset($payload['lines']) && is_array($payload['lines'])) {
            foreach ($payload['lines'] as $index => $line) {
                if (! is_array($line)) {
                    continue;
                }
                foreach (self::ALIASES as $snake => $camel) {
                    if (! array_key_exists($camel, $line) && array_key_exists($snake, $line)) {
                        $payload['lines'][$index][$camel] = $line[$snake];
                    }
                }
            }
        }

        return $payload;
    }

    private function companyId(Request $request): ?string
    {
        return $request->query('companyId') ?? $request->input('companyId') ?? $this->ctx($request)->companyId;
    }

    private function slabRules(): array
    {
        return [
            'hsnSacId' => ['sometimes', 'nullable', 'uuid', 'exists:tax_hsn_sac_masters,id'],
            'stockItemId' => ['sometimes', 'nullable', 'uuid', 'exists:stock_items,id'],
            'stockGroupId' => ['sometimes', 'nullable', 'uuid', 'exists:stock_groups,id'],
            'accountLedgerId' => ['sometimes', 'nullable', 'uuid', 'exists:account_ledgers,id'],
            'taxabilityType' => ['sometimes', 'in:TAXABLE,EXEMPT,NIL_RATED,NON_GST'],
            'effectiveFrom' => ['sometimes', 'date'],
            'minUnitPrice' => ['sometimes', 'numeric', 'min:0'],
            'maxUnitPrice' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'igstRate' => ['sometimes', 'numeric', 'min:0', 'max:100'],
            'cgstRate' => ['sometimes', 'numeric', 'min:0', 'max:100'],
            'sgstRate' => ['sometimes', 'numeric', 'min:0', 'max:100'],
            'cessRate' => ['sometimes', 'numeric', 'min:0', 'max:100'],
            'cessFlatPerUnit' => ['sometimes', 'numeric', 'min:0'],
            'isReverseCharge' => ['sometimes', 'boolean'],
        ];
    }

    private function partyProfileRules(bool $partial = false): array
    {
        return [
            'accountLedgerId' => [$partial ? 'sometimes' : 'required', 'uuid', 'exists:account_ledgers,id'],
            'gstRegistrationType' => ['sometimes', 'in:UNREGISTERED,REGULAR,COMPOSITION,SEZ,OVERSEAS,DEEMED_EXPORT'],
            'gstin' => ['sometimes', 'nullable', 'string', 'max:15'],
            'pan' => ['sometimes', 'nullable', 'string', 'max:10'],
            'stateCode' => ['sometimes', 'nullable', 'string', 'max:2'],
            'isTdsApplicable' => ['sometimes', 'boolean'],
            'defaultTdsSectionId' => ['sometimes', 'nullable', 'uuid', 'exists:tds_tcs_sections,id'],
            'lowerDeductionCertNo' => ['sometimes', 'nullable', 'string', 'max:50'],
            'lowerDeductionRate' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:100'],
            'lowerDeductionValidTo' => ['sometimes', 'nullable', 'date'],
            'isTcsApplicable' => ['sometimes', 'boolean'],
            'defaultTcsSectionId' => ['sometimes', 'nullable', 'uuid', 'exists:tds_tcs_sections,id'],
            'isTransporter' => ['sometimes', 'boolean'],
            'transporterId' => ['sometimes', 'nullable', 'string', 'max:15'],
        ];
    }

    private function sectionRules(bool $partial = false): array
    {
        return [
            'taxCategory' => ['sometimes', 'in:TDS,TCS'],
            'sectionCode' => [$partial ? 'sometimes' : 'required', 'string', 'max:20'],
            'natureOfPayment' => ['sometimes', 'nullable', 'string', 'max:150'],
            'effectiveFrom' => ['sometimes', 'date'],
            'singleTxnThreshold' => ['sometimes', 'numeric', 'min:0'],
            'annualAggregateThreshold' => ['sometimes', 'numeric', 'min:0'],
            'rateWithPan' => ['sometimes', 'numeric', 'min:0', 'max:100'],
            'rateWithoutPan' => ['sometimes', 'numeric', 'min:0', 'max:100'],
            'payableLedgerId' => [$partial ? 'sometimes' : 'required', 'uuid', 'exists:account_ledgers,id'],
            'receivableLedgerId' => ['sometimes', 'nullable', 'uuid', 'exists:account_ledgers,id'],
            'isActive' => ['sometimes', 'boolean'],
        ];
    }

    private function ctx(Request $request): AuditContext
    {
        return $request->attributes->get('audit_context') ?? AuditContext::fromRequest($request);
    }

    private function audit(Request $request, string $type, string $id, string $action, ?array $old, ?array $new): void
    {
        AuditLogger::log('TAXATION', $type, $id, $action, $this->ctx($request), null, $old, $new);
    }

    private function ok(mixed $data, string $message = 'OK', int $code = 200): JsonResponse
    {
        return response()->json(['status' => true, 'code' => $code, 'message' => $message, 'data' => $data], $code);
    }
}
