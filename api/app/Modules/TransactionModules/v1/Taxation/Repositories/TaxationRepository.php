<?php

namespace App\Modules\TransactionModules\v1\Taxation\Repositories;

use App\Modules\TransactionModules\v1\Taxation\Contracts\TaxationRepositoryInterface;
use App\Modules\TransactionModules\v1\Taxation\Models\CompanyTaxRegistration;
use App\Modules\TransactionModules\v1\Taxation\Models\GstTaxSlab;
use App\Modules\TransactionModules\v1\Taxation\Models\PartyTaxProfile;
use App\Modules\TransactionModules\v1\Taxation\Models\TaxHsnSacMaster;
use App\Modules\TransactionModules\v1\Taxation\Models\TaxLedgerMapping;
use App\Modules\TransactionModules\v1\Taxation\Models\TdsTcsSection;
use App\Modules\TransactionModules\v1\Taxation\Models\VoucherEinvoiceEwaybill;
use App\Modules\TransactionModules\v1\Taxation\Models\VoucherTaxLine;
use App\Modules\TransactionModules\v1\Taxation\Models\VoucherTdsTcsEntry;
use App\Support\Crud\BaseRepository;
use Illuminate\Support\Collection;

class TaxationRepository extends BaseRepository implements TaxationRepositoryInterface
{
    protected string $model = CompanyTaxRegistration::class;

    public function registrations(?string $companyId): Collection
    {
        return CompanyTaxRegistration::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->orderByDesc('effective_from')
            ->get();
    }

    public function createRegistration(array $data, ?string $companyId): CompanyTaxRegistration
    {
        return CompanyTaxRegistration::query()->create($this->mapRegistration($data, $companyId));
    }

    public function updateRegistration(string $id, array $data): CompanyTaxRegistration
    {
        $record = CompanyTaxRegistration::query()->findOrFail($id);
        $record->fill($this->mapRegistration($data, $record->company_id, false));
        $record->save();

        return $record->fresh();
    }

    public function deleteRegistration(string $id): void
    {
        CompanyTaxRegistration::query()->findOrFail($id)->delete();
    }

    public function hsnMasters(?string $companyId, ?string $code = null): Collection
    {
        return TaxHsnSacMaster::query()
            ->when($companyId, fn ($q) => $q->where(function ($inner) use ($companyId) {
                $inner->whereNull('company_id')->orWhere('company_id', $companyId);
            }))
            ->when($code, fn ($q) => $q->where('code', 'like', $code.'%'))
            ->orderBy('code')
            ->get();
    }

    public function saveHsn(array $data, ?string $companyId): TaxHsnSacMaster
    {
        return TaxHsnSacMaster::query()->updateOrCreate(
            ['company_id' => $companyId, 'code' => trim((string) $data['code'])],
            [
                'code_type' => strtoupper((string) ($data['codeType'] ?? 'HSN')),
                'description' => (string) $data['description'],
                'is_active' => (bool) ($data['isActive'] ?? true),
            ],
        );
    }

    public function updateHsn(string $id, array $data): TaxHsnSacMaster
    {
        $record = TaxHsnSacMaster::query()->findOrFail($id);
        if (array_key_exists('code', $data)) {
            $record->code = trim((string) $data['code']);
        }
        if (array_key_exists('codeType', $data)) {
            $record->code_type = strtoupper((string) $data['codeType']);
        }
        if (array_key_exists('description', $data)) {
            $record->description = (string) $data['description'];
        }
        if (array_key_exists('isActive', $data)) {
            $record->is_active = (bool) $data['isActive'];
        }
        $record->save();

        return $record->fresh();
    }

    public function deleteHsn(string $id): void
    {
        TaxHsnSacMaster::query()->findOrFail($id)->delete();
    }

    public function slabs(?string $companyId, array $filters = []): Collection
    {
        return GstTaxSlab::query()
            ->when($companyId, fn ($q) => $q->where(function ($inner) use ($companyId) {
                $inner->whereNull('company_id')->orWhere('company_id', $companyId);
            }))
            ->when($filters['stockItemId'] ?? null, fn ($q, $value) => $q->where('stock_item_id', $value))
            ->when($filters['stockGroupId'] ?? null, fn ($q, $value) => $q->where('stock_group_id', $value))
            ->when($filters['accountLedgerId'] ?? null, fn ($q, $value) => $q->where('account_ledger_id', $value))
            ->when($filters['hsnSacId'] ?? null, fn ($q, $value) => $q->where('hsn_sac_id', $value))
            ->orderByDesc('effective_from')
            ->get();
    }

    public function createSlab(array $data, ?string $companyId): GstTaxSlab
    {
        return GstTaxSlab::query()->create($this->mapSlab($data, $companyId));
    }

    public function updateSlab(string $id, array $data): GstTaxSlab
    {
        $record = GstTaxSlab::query()->findOrFail($id);
        $record->fill($this->mapSlab($data, $record->company_id, false));
        $record->save();

        return $record->fresh();
    }

    public function deleteSlab(string $id): void
    {
        GstTaxSlab::query()->findOrFail($id)->delete();
    }

    public function partyProfiles(): Collection
    {
        return PartyTaxProfile::query()->orderBy('created_at')->get();
    }

    public function savePartyProfile(array $data): PartyTaxProfile
    {
        return PartyTaxProfile::query()->updateOrCreate(
            ['account_ledger_id' => $data['accountLedgerId']],
            $this->mapPartyProfile($data),
        );
    }

    public function updatePartyProfile(string $id, array $data): PartyTaxProfile
    {
        $record = PartyTaxProfile::query()->findOrFail($id);
        $record->fill($this->mapPartyProfile($data));
        $record->save();

        return $record->fresh();
    }

    public function deletePartyProfile(string $id): void
    {
        PartyTaxProfile::query()->findOrFail($id)->delete();
    }

    public function ledgerMappings(?string $companyId): Collection
    {
        return TaxLedgerMapping::query()
            ->when($companyId, fn ($q) => $q->where(function ($inner) use ($companyId) {
                $inner->whereNull('company_id')->orWhere('company_id', $companyId);
            }))
            ->orderBy('tax_component')
            ->orderBy('direction')
            ->get();
    }

    public function saveLedgerMapping(array $data, ?string $companyId): TaxLedgerMapping
    {
        $rate = $data['ratePercent'] ?? null;

        return TaxLedgerMapping::query()->updateOrCreate(
            [
                'company_id' => $companyId,
                'tax_component' => strtoupper((string) $data['taxComponent']),
                'direction' => strtoupper((string) $data['direction']),
                'rate_percent' => $rate === null ? null : (float) $rate,
            ],
            ['account_ledger_id' => $data['accountLedgerId']],
        );
    }

    public function deleteLedgerMapping(string $id): void
    {
        TaxLedgerMapping::query()->findOrFail($id)->delete();
    }

    public function tdsSections(?string $companyId): Collection
    {
        return TdsTcsSection::query()
            ->when($companyId, fn ($q) => $q->where(function ($inner) use ($companyId) {
                $inner->whereNull('company_id')->orWhere('company_id', $companyId);
            }))
            ->orderBy('section_code')
            ->get();
    }

    public function createTdsSection(array $data, ?string $companyId): TdsTcsSection
    {
        return TdsTcsSection::query()->create($this->mapSection($data, $companyId));
    }

    public function updateTdsSection(string $id, array $data): TdsTcsSection
    {
        $record = TdsTcsSection::query()->findOrFail($id);
        $record->fill($this->mapSection($data, $record->company_id, false));
        $record->save();

        return $record->fresh();
    }

    public function deleteTdsSection(string $id): void
    {
        TdsTcsSection::query()->findOrFail($id)->delete();
    }

    public function saveEinvoice(string $voucherId, array $data): VoucherEinvoiceEwaybill
    {
        $record = VoucherEinvoiceEwaybill::query()->firstOrNew(['voucher_id' => $voucherId]);
        $record->fill([
            'irn' => $data['irn'] ?? null,
            'ack_no' => $data['ackNo'] ?? null,
            'ack_date' => $data['ackDate'] ?? null,
            'signed_qr_code' => $data['signedQrCode'] ?? null,
            'einvoice_status' => $data['einvoiceStatus'] ?? (($data['irn'] ?? null) ? 'GENERATED' : 'PENDING'),
        ]);
        $record->save();

        return $record->fresh();
    }

    public function saveEwaybill(string $voucherId, array $data): VoucherEinvoiceEwaybill
    {
        $record = VoucherEinvoiceEwaybill::query()->firstOrNew(['voucher_id' => $voucherId]);
        $record->fill([
            'ewb_no' => $data['ewbNo'] ?? null,
            'ewb_date' => $data['ewbDate'] ?? null,
            'ewb_valid_upto' => $data['ewbValidUpto'] ?? null,
            'distance_km' => (int) ($data['distanceKm'] ?? 0),
            'transport_mode' => strtoupper((string) ($data['transportMode'] ?? 'ROAD')),
            'vehicle_type' => strtoupper((string) ($data['vehicleType'] ?? 'REGULAR')),
            'ewb_status' => $data['ewbStatus'] ?? (($data['ewbNo'] ?? null) ? 'GENERATED' : 'PENDING'),
        ]);
        $record->save();

        return $record->fresh();
    }

    public function compliance(string $voucherId): array
    {
        return [
            'tax_lines' => VoucherTaxLine::query()->where('voucher_id', $voucherId)->get(),
            'tds_tcs_entries' => VoucherTdsTcsEntry::query()->where('voucher_id', $voucherId)->get(),
            'einvoice_ewaybill' => VoucherEinvoiceEwaybill::query()->where('voucher_id', $voucherId)->first(),
        ];
    }

    private function mapRegistration(array $input, ?string $companyId, bool $withCompany = true): array
    {
        $gstin = isset($input['gstin']) ? strtoupper(trim((string) $input['gstin'])) : null;
        $data = [
            'branch_id' => $input['branchId'] ?? null,
            'gstin' => $gstin,
            'state_code' => $input['stateCode'] ?? ($gstin ? substr($gstin, 0, 2) : null),
            'registration_type' => strtoupper((string) ($input['registrationType'] ?? 'REGULAR')),
            'tan_number' => $input['tanNumber'] ?? null,
            'pan_number' => $input['panNumber'] ?? ($gstin ? substr($gstin, 2, 10) : null),
            'einvoice_enabled' => (bool) ($input['einvoiceEnabled'] ?? false),
            'ewaybill_enabled' => (bool) ($input['ewaybillEnabled'] ?? false),
            'ewaybill_threshold' => (float) ($input['ewaybillThreshold'] ?? 50000),
            'effective_from' => $input['effectiveFrom'] ?? now()->toDateString(),
            'is_active' => (bool) ($input['isActive'] ?? true),
        ];
        if ($withCompany) {
            $data['company_id'] = $companyId;
        }

        return $data;
    }

    private function mapSlab(array $input, ?string $companyId, bool $withCompany = true): array
    {
        $data = [
            'hsn_sac_id' => $input['hsnSacId'] ?? null,
            'stock_item_id' => $input['stockItemId'] ?? null,
            'stock_group_id' => $input['stockGroupId'] ?? null,
            'account_ledger_id' => $input['accountLedgerId'] ?? null,
            'taxability_type' => strtoupper((string) ($input['taxabilityType'] ?? 'TAXABLE')),
            'effective_from' => $input['effectiveFrom'] ?? now()->toDateString(),
            'min_unit_price' => (float) ($input['minUnitPrice'] ?? 0),
            'max_unit_price' => isset($input['maxUnitPrice']) && $input['maxUnitPrice'] !== null && $input['maxUnitPrice'] !== '' ? (float) $input['maxUnitPrice'] : null,
            'igst_rate' => (float) ($input['igstRate'] ?? 0),
            'cgst_rate' => (float) ($input['cgstRate'] ?? 0),
            'sgst_rate' => (float) ($input['sgstRate'] ?? 0),
            'cess_rate' => (float) ($input['cessRate'] ?? 0),
            'cess_flat_per_unit' => (float) ($input['cessFlatPerUnit'] ?? 0),
            'is_reverse_charge' => (bool) ($input['isReverseCharge'] ?? false),
        ];
        if ($withCompany) {
            $data['company_id'] = $companyId;
        }

        return $data;
    }

    private function mapPartyProfile(array $input): array
    {
        $data = [];
        $map = [
            'gstRegistrationType' => ['gst_registration_type', 'strtoupper'],
            'gstin' => ['gstin', null],
            'pan' => ['pan', null],
            'stateCode' => ['state_code', null],
            'isTdsApplicable' => ['is_tds_applicable', 'bool'],
            'defaultTdsSectionId' => ['default_tds_section_id', null],
            'lowerDeductionCertNo' => ['lower_deduction_cert_no', null],
            'lowerDeductionRate' => ['lower_deduction_rate', null],
            'lowerDeductionValidTo' => ['lower_deduction_valid_to', null],
            'isTcsApplicable' => ['is_tcs_applicable', 'bool'],
            'defaultTcsSectionId' => ['default_tcs_section_id', null],
            'isTransporter' => ['is_transporter', 'bool'],
            'transporterId' => ['transporter_id', null],
        ];
        foreach ($map as $key => [$column, $cast]) {
            if (! array_key_exists($key, $input)) {
                continue;
            }
            $value = $input[$key];
            if ($value !== null) {
                if ($cast === 'strtoupper') {
                    $value = strtoupper((string) $value);
                } elseif ($cast === 'bool') {
                    $value = (bool) $value;
                }
            }
            $data[$column] = $value;
        }
        if ($data === []) {
            $data['gst_registration_type'] = 'UNREGISTERED';
        }

        return $data;
    }

    private function mapSection(array $input, ?string $companyId, bool $withCompany = true): array
    {
        $data = [];
        $map = [
            'taxCategory' => ['tax_category', 'strtoupper', 'TDS'],
            'sectionCode' => ['section_code', null, null],
            'natureOfPayment' => ['nature_of_payment', null, ''],
            'effectiveFrom' => ['effective_from', null, now()->toDateString()],
            'singleTxnThreshold' => ['single_txn_threshold', 'float', 0],
            'annualAggregateThreshold' => ['annual_aggregate_threshold', 'float', 0],
            'rateWithPan' => ['rate_with_pan', 'float', 0],
            'rateWithoutPan' => ['rate_without_pan', 'float', 20],
            'payableLedgerId' => ['payable_ledger_id', null, null],
            'receivableLedgerId' => ['receivable_ledger_id', null, null],
            'isActive' => ['is_active', 'bool', true],
        ];
        foreach ($map as $key => [$column, $cast, $default]) {
            if (! array_key_exists($key, $input)) {
                continue;
            }
            $value = $input[$key];
            if ($value === null && $default !== null) {
                $value = $default;
            }
            if ($value !== null) {
                if ($cast === 'strtoupper') {
                    $value = strtoupper((string) $value);
                } elseif ($cast === 'float') {
                    $value = (float) $value;
                } elseif ($cast === 'bool') {
                    $value = (bool) $value;
                }
            }
            $data[$column] = $value;
        }
        if ($withCompany) {
            $data['company_id'] = $companyId;
        }

        return $data;
    }
}
