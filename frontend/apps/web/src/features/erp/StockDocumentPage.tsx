import type { CSSProperties } from 'react';
import { useEffect, useMemo, useState } from 'react';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { SelectSheet, api, getApiErrorMessage, toast } from '@aipt/shared';
import { StockDocumentPayloadSchema, type StockDocumentPayload, type StockMovement } from '@aipt/erp';
import { erpApi } from './client';
import { erpErrorMessage } from './errors';
import { useAuth } from '../../lib/authProvider';
import {
  STOCK_DOCUMENT_CONFIGS,
  type StockDocumentConfig,
  openingStockStatusQueryOptions,
  stockItemOptionsQueryOptions,
  stockMovementsQueryOptions,
  stockVoucherDetailQueryOptions,
  stockVoucherListQueryOptions,
  storageUnitOptionsQueryOptions,
  voucherTypesQueryOptions,
} from './stock-documents';

interface EntryRow {
  key: string;
  itemId: string;
  storageUnitId: string;
  batchNo: string;
  serialNo: string;
  quantity: string;
  rate: string;
  discountPercent: string;
  movementType: 'in' | 'out';
}

interface LedgerOption {
  id: string;
  name: string;
  code?: string | null;
  is_party?: boolean;
  ledgerable_type?: string | null;
}

interface EntryComponent {
  component_key: string;
  enabled?: boolean;
  visibility?: string;
  required?: boolean;
  position?: number;
  label?: string;
}

interface EntrySchema {
  components?: EntryComponent[];
  ledgers?: LedgerOption[];
  classes?: Array<{ id: string; name: string; is_default?: boolean }>;
  voucher_class?: { id: string; name: string } | null;
  configuration?: { validation?: { require_party?: boolean } };
}

const PARTY_TYPES = ['customer', 'supplier', 'distributor', 'transporter', 'employee', 'vendor', 'agent'];
const unwrapSchema = (response: { data?: { data?: unknown } }) => (response.data?.data ?? response.data) as unknown;

function newRow(direction: 'in' | 'out' = 'in'): EntryRow {
  return {
    key: Math.random().toString(36).slice(2),
    itemId: '',
    storageUnitId: '',
    batchNo: '',
    serialNo: '',
    quantity: '',
    rate: '',
    discountPercent: '',
    movementType: direction,
  };
}

function initialRows(config: StockDocumentConfig): EntryRow[] {
  if (config.allowMixedDirection) {
    return [newRow('in'), newRow('out')];
  }

  return [newRow(config.fixedDirection ?? 'in')];
}

function datePart(value: unknown): string {
  return typeof value === 'string' ? value.slice(0, 10) : '';
}

function asRecord(value: unknown): Record<string, unknown> {
  return value && typeof value === 'object' ? (value as Record<string, unknown>) : {};
}

export function StockDocumentPage({ kind }: { kind: 'delivery_note' | 'receipt_note' | 'opening_stock' | 'conversion_journal' }) {
  const config = STOCK_DOCUMENT_CONFIGS[kind];
  const queryClient = useQueryClient();
  const { company, userFiscalYear } = useAuth();
  const defaultFiscalYearId = userFiscalYear?.fiscalYearId ?? '';
  const defaultCompanyId = company?.id ?? '';

  const voucherTypes = useQuery(voucherTypesQueryOptions());
  const itemOptions = useQuery(stockItemOptionsQueryOptions());
  const storageUnitOptions = useQuery(storageUnitOptionsQueryOptions());
  const openingStatus = useQuery({ ...openingStockStatusQueryOptions(), enabled: kind === 'opening_stock' && !!localStorage.getItem('token') });

  const voucherType = useMemo(
    () => (voucherTypes.data ?? []).find((type) => String(type.code ?? '').toUpperCase() === config.voucherCode),
    [voucherTypes.data, config.voucherCode],
  );
  const voucherTypeId = voucherType ? String(voucherType.id) : '';
  const enabledToken = !!localStorage.getItem('token');
  const list = useQuery({ ...stockVoucherListQueryOptions(voucherTypeId || undefined), enabled: !!voucherTypeId });

  const [editingId, setEditingId] = useState<string | null>(null);
  const [detailError, setDetailError] = useState('');
  const detail = useQuery({ ...stockVoucherDetailQueryOptions(editingId ?? ''), enabled: !!editingId });

  const [voucherDate, setVoucherDate] = useState(new Date().toISOString().slice(0, 10));
  const [referenceNo, setReferenceNo] = useState('');
  const [remarks, setRemarks] = useState('');
  const [rows, setRows] = useState<EntryRow[]>(() => initialRows(config));
  const [formError, setFormError] = useState('');
  const [formOpen, setFormOpen] = useState(false);
  const [partyLedgerId, setPartyLedgerId] = useState('');
  const [transactionLedgerId, setTransactionLedgerId] = useState('');

  const entrySchemaQuery = useQuery({
    queryKey: ['voucher-config', 'entry-schema', voucherTypeId, defaultFiscalYearId, voucherDate],
    enabled: enabledToken && !!voucherTypeId,
    staleTime: 30000,
    queryFn: async () =>
      unwrapSchema(
        await api.get('/voucher-config/entry-schema', {
          params: {
            voucher_type_id: voucherTypeId,
            fiscal_year_id: defaultFiscalYearId || undefined,
            date: voucherDate || undefined,
          },
        }),
      ) as EntrySchema,
  });

  const schema = entrySchemaQuery.data;
  const componentByKey = useMemo(
    () =>
      Object.fromEntries(
        (schema?.components ?? [])
          .filter((component) => component.enabled !== false && component.visibility !== 'hidden')
          .map((component) => [component.component_key, component]),
      ),
    [schema],
  );
  const hasComponent = (key: string) => !!componentByKey[key];
  const isComponentRequired = (key: string) => !!componentByKey[key]?.required;
  const isPureStock = kind === 'opening_stock' || kind === 'conversion_journal';
  const showParty = hasComponent('party_ledger') && !isPureStock;
  const showTransaction = kind === 'delivery_note' || kind === 'receipt_note' || hasComponent('account_ledger');
  const requiredParty = showParty && (isComponentRequired('party_ledger') || hasComponent('item_grid') || !!schema?.configuration?.validation?.require_party);
  const requiredTransaction = showTransaction && (isComponentRequired('account_ledger') || hasComponent('item_grid'));
  const showItemGrid = !schema || hasComponent('item_grid');
  const showWarehouse = !schema || hasComponent('warehouse');
  const showQuantity = !schema || hasComponent('quantity');
  const showRate = !schema || hasComponent('rate');
  const showDiscount = hasComponent('discount');
  const showBatch = !schema || hasComponent('batch_details');
  const showSerial = hasComponent('serial_number_details');
  const showReference = !schema || hasComponent('reference');
  const showNarration = !schema || hasComponent('narration');

  const eligibleLedgers: LedgerOption[] = useMemo(
    () => schema?.ledgers ?? [],
    [schema],
  );
  const partyLedgers = useMemo(
    () =>
      eligibleLedgers.filter((ledger) =>
        ledger.is_party !== undefined
          ? ledger.is_party
          : PARTY_TYPES.includes(String(ledger.ledgerable_type ?? '').toLowerCase().split('\\').pop() ?? ''),
      ),
    [eligibleLedgers],
  );
  const transactionLedgers = useMemo(
    () => eligibleLedgers.filter((ledger) => !partyLedgers.some((party) => party.id === ledger.id)),
    [eligibleLedgers, partyLedgers],
  );
  const ledgerGateReady = (!showParty || !requiredParty || !!partyLedgerId) && (!showTransaction || !requiredTransaction || !!transactionLedgerId);
  const selectedTransactionLedger = transactionLedgers.find((ledger) => ledger.id === transactionLedgerId);
  const selectedPartyLedger = partyLedgers.find((ledger) => ledger.id === partyLedgerId);
  const itemSectionLabel = componentByKey.item_grid?.label ?? 'Stock items';
  const itemsTotal = rows.reduce((sum, row) => {
    const gross = Number(row.quantity || 0) * Number(row.rate || 0);
    const discount = (gross * Number(row.discountPercent || 0)) / 100;
    return sum + Math.max(0, gross - discount);
  }, 0);

  const fiscalStart = useMemo(() => {
    if (kind !== 'opening_stock') return '';
    const statusFy = asRecord(openingStatus.data).fiscal_year;
    return datePart(asRecord(statusFy).start_date) || datePart(
      (userFiscalYear as unknown as Record<string, unknown> | null)?.startDate,
    );
  }, [kind, openingStatus.data, userFiscalYear]);

  useEffect(() => {
    if (kind === 'opening_stock' && fiscalStart && !editingId) {
      setVoucherDate(fiscalStart);
    }
  }, [kind, fiscalStart, editingId]);

  useEffect(() => {
    if (!editingId || !detail.data) return;
    const raw = detail.data as unknown as Record<string, unknown>;
    setVoucherDate(datePart(raw.voucherDate) || datePart(raw.voucher_date));
    setReferenceNo(String(raw.referenceNo ?? raw.reference_no ?? ''));
    setRemarks(String(raw.remarks ?? ''));
    const partyRaw = asRecord(raw.partyLedger ?? raw.party_ledger);
    const transactionRaw = asRecord(raw.transactionLedger ?? raw.transaction_ledger);
    setPartyLedgerId(String(partyRaw.id ?? raw.party_ledger_id ?? ''));
    setTransactionLedgerId(String(transactionRaw.id ?? raw.transaction_ledger_id ?? ''));
    const journal = asRecord(raw.stockJournal ?? raw.stock_journal);
    const entries = (journal.stockJournalEntries ?? journal.stock_journal_entries ?? []) as Record<string, unknown>[];
    const mapped = entries.map((entry) => {
      const locationItems = (entry.stockJournalStorageUnitEntries ?? entry.stock_journal_storage_unit_entries ?? []) as Record<string, unknown>[];
      const first = asRecord(locationItems[0]);
      return {
        key: Math.random().toString(36).slice(2),
        itemId: String(entry.stockItemId ?? entry.stock_item_id ?? ''),
        storageUnitId: String(first.storageUnitId ?? first.storage_unit_id ?? entry.stockUnitId ?? entry.storage_unit_id ?? ''),
        batchNo: String(first.batchNo ?? first.batch_no ?? ''),
        serialNo: String(first.serialNo ?? first.serial_no ?? ''),
        quantity: String(entry.actualQuantity ?? entry.actual_quantity ?? ''),
        rate: String(entry.rate ?? ''),
        discountPercent: String(entry.discountPercentage ?? entry.discount_percentage ?? ''),
        movementType: String(entry.movementType ?? entry.movement_type ?? config.fixedDirection ?? 'in') === 'out' ? 'out' : 'in',
      } satisfies EntryRow;
    });
    setRows(mapped.length ? mapped : initialRows(config));
  }, [editingId, detail.data, config.fixedDirection]);

  const invalidate = async () => {
    await queryClient.invalidateQueries({ queryKey: ['erp'] });
  };

  const saveMutation = useMutation({
    mutationFn: (payload: StockDocumentPayload) =>
      editingId ? erpApi.vouchers.updateStockDocument(editingId, payload) : erpApi.vouchers.createStockDocument(payload),
    onSuccess: async () => {
      await invalidate();
      toast.success(`${config.title.replace(/s$/, '')} saved.`);
      resetForm();
    },
    onError: (error) => setFormError(erpErrorMessage(error, 'Could not save the stock document.')),
  });

  const deleteMutation = useMutation({
    mutationFn: (id: string) => erpApi.vouchers.remove(id),
    onSuccess: async () => {
      await invalidate();
      toast.success('Voucher deleted.');
    },
    onError: (error) => toast.error(erpErrorMessage(error, 'Could not delete the voucher.')),
  });

  function resetForm() {
    setEditingId(null);
    setFormOpen(false);
    setFormError('');
    setReferenceNo('');
    setRemarks('');
    setPartyLedgerId('');
    setTransactionLedgerId('');
    setRows(initialRows(config));
    setVoucherDate(kind === 'opening_stock' && fiscalStart ? fiscalStart : new Date().toISOString().slice(0, 10));
  }

  function openCreate() {
    setEditingId(null);
    setFormError('');
    setReferenceNo('');
    setRemarks('');
    setPartyLedgerId('');
    setTransactionLedgerId('');
    setRows(initialRows(config));
    setVoucherDate(kind === 'opening_stock' && fiscalStart ? fiscalStart : new Date().toISOString().slice(0, 10));
    setFormOpen(true);
  }

  function addRow() {
    if (!ledgerGateReady) {
      const message = 'Select the party ledger and transaction ledger before item entry.';
      setFormError(message);
      toast.error('Select ledgers first', message);
      return;
    }
    setFormError('');
    setRows((current) => [...current, newRow(config.fixedDirection ?? 'in')]);
  }

  function openEdit(id: string) {
    setFormError('');
    setDetailError('');
    setEditingId(id);
    setFormOpen(true);
  }


  function updateRow(key: string, field: keyof EntryRow, value: string) {
    setRows((current) => current.map((row) => (row.key === key ? { ...row, [field]: value } : row)));
  }

  function submit(event: React.FormEvent) {
    event.preventDefault();
    if (!voucherTypeId) {
      setFormError('Voucher type is missing. Run the voucher seeding command for this company.');
      return;
    }
    if (!ledgerGateReady) {
      const message = 'Select the required party ledger and transaction ledger before item entry.';
      setFormError(message);
      toast.error('Select ledgers first', message);
      return;
    }

    const invalidRow = rows.find((row) => !row.itemId || !row.storageUnitId || Number(row.quantity) <= 0);
    if (invalidRow) {
      setFormError('Select an item and storage location, and enter a quantity greater than zero for every row.');
      return;
    }

    if (kind === 'conversion_journal') {
      const hasInward = rows.some((row) => row.movementType === 'in');
      const hasOutward = rows.some((row) => row.movementType === 'out');
      if (!hasInward || !hasOutward) {
        setFormError('A Conversion Journal needs at least one inward entry and one outward entry.');
        return;
      }
    }

    const payload = {
      voucher_date: voucherDate,
      voucher_type_id: voucherTypeId,
      fiscal_year_id: defaultFiscalYearId,
      company_id: defaultCompanyId,
      status: 'draft',
      module: config.module,
      reference_no: referenceNo || undefined,
      remarks: remarks || undefined,
      party_ledger: partyLedgerId ? { ledger_id: partyLedgerId } : undefined,
      transaction_ledger: transactionLedgerId ? { ledger_id: transactionLedgerId } : undefined,
      stock_journal: {
        journal_date: voucherDate,
        remarks: remarks || undefined,
        stock_journal_entries: rows.map((row) => {
          const quantity = Number(row.quantity || 0);
          const rate = Number(row.rate || 0);
          const discountPercent = Number(row.discountPercent || 0);
          const gross = quantity * rate;
          const discount = Math.round(gross * discountPercent) / 100;
          const amount = Math.max(0, gross - discount);
          const movement = config.allowMixedDirection ? row.movementType : config.fixedDirection ?? 'in';
          return {
            stock_item_id: row.itemId,
            storage_unit_id: row.storageUnitId,
            movement_type: movement,
            actual_quantity: quantity,
            billing_quantity: quantity,
            rate,
            discount_percentage: discountPercent,
            discount,
            amount,
            stock_journal_storage_unit_entries: [
              {
                storage_unit_id: row.storageUnitId,
                batch_no: row.batchNo || undefined,
                serial_no: row.serialNo || undefined,
                movement_type: movement,
                actual_quantity: quantity,
                billing_quantity: quantity,
                rate,
                discount_percentage: discountPercent,
                discount,
                amount,
              },
            ],
          };
        }),
      },
    };

    const parsed = StockDocumentPayloadSchema.safeParse(payload);
    if (!parsed.success) {
      setFormError(parsed.error.issues[0]?.message ?? 'Check the form values.');
      return;
    }
    setFormError('');
    saveMutation.mutate(parsed.data);
  }

  const records = (list.data ?? []) as unknown as Record<string, unknown>[];
  const openingInfo = asRecord(openingStatus.data);
  const openingExists = kind === 'opening_stock' && Boolean(openingInfo.has_existing_opening);
  const filteredRecords = openingExists
    ? records.filter((record) => String(record.id) === String(openingInfo.opening_voucher_id))
    : records;
  const showForm = formOpen;

  return (
    <div>
      <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', gap: '1rem', flexWrap: 'wrap' }}>
        <div>
          <h2 style={{ fontSize: '1.125rem', margin: 0 }}>{config.title}</h2>
          <p style={{ margin: '0.25rem 0 0', color: 'var(--muted-foreground)', fontSize: '0.85rem' }}>{config.description}</p>
        </div>
        <button type="button" style={buttonStyle} onClick={openCreate} disabled={kind === 'opening_stock' && openingExists}>
          + New {config.title.replace(/s$/, '')}
        </button>
      </div>

      {kind === 'opening_stock' && openingExists && !editingId ? (
        <div style={{ margin: '0.75rem 0', display: 'flex', gap: '0.75rem', alignItems: 'center', flexWrap: 'wrap' }}>
          <span style={{ color: 'var(--muted-foreground)', fontSize: '0.85rem' }}>
            Opening stock is already set for this fiscal year.
          </span>
          <button
            type="button"
            style={buttonStyle}
            onClick={() => {
              const existingId = String(openingInfo.opening_voucher_id ?? '');
              if (existingId) openEdit(existingId);
            }}
          >
            Edit opening stock
          </button>
        </div>
      ) : null}

      {!voucherTypeId && !voucherTypes.isLoading ? (
        <p style={{ color: 'var(--destructive)' }}>
          Voucher type {config.voucherCode} is missing for this company. Run `php artisan voucher:seed-classes`.
        </p>
      ) : null}

      {showForm ? (
        <form
          onSubmit={submit}
          onKeyDown={(event) => {
            const key = event.key.toLowerCase();
            if (event.altKey && key === 's') {
              event.preventDefault();
              event.currentTarget.requestSubmit();
            } else if (event.altKey && key === 'a') {
              event.preventDefault();
              addRow();
            } else if (key === 'escape') {
              event.preventDefault();
              resetForm();
            }
          }}
          style={formCardStyle}
        >
          <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', gap: '0.75rem', flexWrap: 'wrap' }}>
            <div>
              <h3 style={{ margin: 0, fontSize: '1rem' }}>{editingId ? `Edit ${config.title.replace(/s$/, '')}` : `New ${config.title.replace(/s$/, '')}`}</h3>
              <span style={{ fontSize: '0.76rem', color: 'var(--muted-foreground)' }}>
                {componentByKey.item_grid ? 'Item entry layout follows the voucher class configuration.' : 'Stock entry layout.'}
              </span>
            </div>
            <div style={{ display: 'flex', gap: '0.4rem', alignItems: 'center', flexWrap: 'wrap' }}>
              <span style={shortcutBarStyle}><Kbd>Alt</Kbd>+<Kbd>S</Kbd> Save</span>
              <span style={shortcutBarStyle}><Kbd>Alt</Kbd>+<Kbd>A</Kbd> Add item</span>
              <span style={shortcutBarStyle}><Kbd>Esc</Kbd> Cancel</span>
            </div>
          </div>
          {detail.isLoading ? <p>Loading voucher…</p> : null}
          {detail.isError ? <p style={{ color: 'var(--destructive)' }}>Could not load the voucher.</p> : null}

          <section style={sectionStyle}>
            <h4 style={sectionTitleStyle}>1. Document details</h4>
            <div style={formGridStyle}>
              <label style={labelStyle}>
                Date
                <input
                  type="date"
                  style={fieldStyle}
                  value={voucherDate}
                  disabled={kind === 'opening_stock'}
                  autoFocus
                  onChange={(event) => setVoucherDate(event.target.value)}
                />
                {kind === 'opening_stock' ? (
                  <span style={{ fontSize: '0.72rem', color: 'var(--muted-foreground)' }}>Opening stock is always dated on the fiscal year start.</span>
                ) : null}
              </label>
              {showReference ? (
                <label style={labelStyle}>
                  Reference no
                  <input style={fieldStyle} value={referenceNo} onChange={(event) => setReferenceNo(event.target.value)} placeholder="Document / bill reference" />
                </label>
              ) : null}
              {showNarration ? (
                <label style={labelStyle}>
                  Narration / remarks
                  <input style={fieldStyle} value={remarks} onChange={(event) => setRemarks(event.target.value)} placeholder="Optional" />
                </label>
              ) : null}
            </div>
          </section>

          {(showParty || showTransaction) && (
            <section style={sectionStyle}>
              <h4 style={sectionTitleStyle}>2. Party and posting ledgers</h4>
              {entrySchemaQuery.isLoading ? <p style={hintStyle}>Loading voucher configuration…</p> : null}
              {entrySchemaQuery.isError ? (
                <p style={{ ...hintStyle, color: 'var(--destructive)' }}>
                  {getApiErrorMessage(entrySchemaQuery.error, 'Could not load voucher configuration.')}
                </p>
              ) : null}
              <div style={{ ...formGridStyle, gridTemplateColumns: 'repeat(auto-fit, minmax(240px, 1fr))' }}>
                {showParty ? (
                  <div style={labelStyle}>
                    Party ledger{requiredParty ? ' *' : ''}
                    <SelectSheet
                      value={partyLedgerId}
                      onChange={setPartyLedgerId}
                      title="Party ledger"
                      description="Select the party before item entry."
                      placeholder={entrySchemaQuery.isLoading ? 'Loading party ledgers…' : 'Select party ledger'}
                      disabled={entrySchemaQuery.isLoading || !ledgerGateReady && rows.length > 1}
                      options={partyLedgers.map((ledger) => ({
                        value: ledger.id,
                        label: ledger.code ? `${ledger.name} (${ledger.code})` : ledger.name,
                      }))}
                    />
                    <span style={inlineHintStyle}>Selected party: {selectedPartyLedger?.name ?? 'None'}</span>
                  </div>
                ) : null}
                {showTransaction ? (
                  <div style={labelStyle}>
                    Transaction ledger{requiredTransaction ? ' *' : ''}
                    <SelectSheet
                      value={transactionLedgerId}
                      onChange={setTransactionLedgerId}
                      title="Transaction ledger"
                      description="Select the ledger for stock or sales value."
                      placeholder={entrySchemaQuery.isLoading ? 'Loading transaction ledgers…' : 'Select transaction ledger'}
                      disabled={entrySchemaQuery.isLoading}
                      options={transactionLedgers.map((ledger) => ({
                        value: ledger.id,
                        label: ledger.code ? `${ledger.name} (${ledger.code})` : ledger.name,
                      }))}
                    />
                    <span style={inlineHintStyle}>
                      {kind === 'delivery_note'
                        ? 'Item total posts here as Sales Value or Stock Value.'
                        : kind === 'receipt_note'
                          ? 'Item total posts here as Purchase Value or Stock Value.'
                          : 'Main posting ledger for this voucher.'}
                    </span>
                  </div>
                ) : null}
              </div>
              {!ledgerGateReady ? (
                <p style={{ margin: 0, fontSize: '0.78rem', color: 'var(--destructive)' }}>
                  Select the required party ledger and transaction ledger before item entry.
                </p>
              ) : null}
            </section>
          )}

          {showItemGrid ? (
            <section style={sectionStyle}>
              <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', gap: '0.5rem', flexWrap: 'wrap' }}>
                <h4 style={{ ...sectionTitleStyle, margin: 0 }}>{showParty || showTransaction ? '3. ' : '2. '}{itemSectionLabel}</h4>
                <button type="button" style={secondaryButton} disabled={!ledgerGateReady} onClick={addRow}>
                  + Add item (Alt+A)
                </button>
              </div>
              {!ledgerGateReady ? (
                <p style={{ margin: 0, fontSize: '0.78rem', color: 'var(--muted-foreground)' }}>
                  Item entry opens after the party ledger and transaction ledger are selected.
                </p>
              ) : null}
              {rows.map((row, index) => {
                const gross = Number(row.quantity || 0) * Number(row.rate || 0);
                const discount = (gross * Number(row.discountPercent || 0)) / 100;
                const amount = Math.max(0, gross - discount);
                return (
                  <div key={row.key} style={entryRowStyle}>
                    <label style={labelStyle}>
                      Item
                      <select style={fieldStyle} disabled={!ledgerGateReady} value={row.itemId} onChange={(event) => updateRow(row.key, 'itemId', event.target.value)}>
                        <option value="">Select item</option>
                        {(itemOptions.data ?? []).map((option) => (
                          <option key={option.value} value={option.value}>{option.label}</option>
                        ))}
                      </select>
                    </label>
                    {config.allowMixedDirection ? (
                      <label style={labelStyle}>
                        Movement
                        <select style={fieldStyle} disabled={!ledgerGateReady} value={row.movementType} onChange={(event) => updateRow(row.key, 'movementType', event.target.value)}>
                          <option value="in">In</option>
                          <option value="out">Out</option>
                        </select>
                      </label>
                    ) : (
                      <div style={{ ...labelStyle, alignSelf: 'end' }}>
                        <span style={{ fontSize: '0.75rem', color: 'var(--muted-foreground)' }}>Movement</span>
                        <div style={{ ...fieldStyle, fontWeight: 600 }}>{config.fixedDirection === 'out' ? 'Out' : 'In'}</div>
                      </div>
                    )}
                    {showWarehouse ? (
                      <label style={labelStyle}>
                        Storage location
                        <select style={fieldStyle} disabled={!ledgerGateReady} value={row.storageUnitId} onChange={(event) => updateRow(row.key, 'storageUnitId', event.target.value)}>
                          <option value="">Select location</option>
                          {(storageUnitOptions.data ?? []).map((option) => (
                            <option key={option.value} value={option.value}>{option.label}</option>
                          ))}
                        </select>
                      </label>
                    ) : null}
                    {showQuantity ? (
                      <label style={labelStyle}>
                        Quantity *
                        <input type="number" min="0" step="any" style={fieldStyle} disabled={!ledgerGateReady} value={row.quantity} onChange={(event) => updateRow(row.key, 'quantity', event.target.value)} />
                      </label>
                    ) : null}
                    {showRate ? (
                      <label style={labelStyle}>
                        Rate
                        <input type="number" min="0" step="any" style={fieldStyle} disabled={!ledgerGateReady} value={row.rate} onChange={(event) => updateRow(row.key, 'rate', event.target.value)} />
                      </label>
                    ) : null}
                    {showDiscount ? (
                      <label style={labelStyle}>
                        Discount %
                        <input type="number" min="0" max="100" step="any" style={fieldStyle} disabled={!ledgerGateReady} value={row.discountPercent} onChange={(event) => updateRow(row.key, 'discountPercent', event.target.value)} placeholder="0" />
                      </label>
                    ) : null}
                    {showBatch ? (
                      <label style={labelStyle}>
                        Batch no
                        <input style={fieldStyle} disabled={!ledgerGateReady} value={row.batchNo} onChange={(event) => updateRow(row.key, 'batchNo', event.target.value)} placeholder="Optional" />
                      </label>
                    ) : null}
                    {showSerial ? (
                      <label style={labelStyle}>
                        Serial no
                        <input style={fieldStyle} disabled={!ledgerGateReady} value={row.serialNo} onChange={(event) => updateRow(row.key, 'serialNo', event.target.value)} placeholder="Optional" />
                      </label>
                    ) : null}
                    <div style={{ ...labelStyle, alignSelf: 'end' }}>
                      <span style={{ fontSize: '0.75rem', color: 'var(--muted-foreground)' }}>Amount</span>
                      <div style={{ ...fieldStyle, fontWeight: 600 }}>{amount.toFixed(2)}</div>
                    </div>
                    {rows.length > 1 ? (
                      <button
                        type="button"
                        style={{ ...dangerStyle, alignSelf: 'end' }}
                        onClick={() => setRows(rows.filter((item) => item.key !== row.key))}
                        aria-label={`Remove row ${index + 1}`}
                      >
                        Remove
                      </button>
                    ) : null}
                  </div>
                );
              })}
              <div style={summaryBarStyle}>
                <span>Items: <strong>{rows.length}</strong></span>
                <span>Items total: <strong>{itemsTotal.toFixed(2)}</strong></span>
                {selectedTransactionLedger ? (
                  <span>
                    Posts to: <strong>{selectedTransactionLedger.name}</strong>
                  </span>
                ) : null}
              </div>
            </section>
          ) : null}

          {formError ? <p role="alert" style={{ color: 'var(--destructive)', margin: 0 }}>{formError}</p> : null}
          {detailError ? <p style={{ color: 'var(--destructive)', margin: 0 }}>{detailError}</p> : null}

          <div style={{ display: 'flex', gap: '0.5rem', justifyContent: 'flex-end' }}>
            <button type="button" style={secondaryButton} onClick={resetForm}>Cancel (Esc)</button>
            <button type="submit" style={buttonStyle} disabled={saveMutation.isPending || !voucherTypeId}>
              {saveMutation.isPending ? 'Saving…' : editingId ? 'Update (Alt+S)' : 'Save (Alt+S)'}
            </button>
          </div>
        </form>
      ) : null}

      {list.error ? <p style={{ color: 'var(--destructive)' }}>{erpErrorMessage(list.error, 'Could not load records.')}</p> : null}
      {list.isLoading ? <p>Loading {config.title.toLowerCase()}…</p> : null}

      <table style={tableStyle}>
        <thead>
          <tr>
            <th style={thStyle}>No</th>
            <th style={thStyle}>Date</th>
            <th style={thStyle}>Type</th>
            <th style={thStyle}>Status</th>
            <th style={thStyle}>Remarks</th>
            <th style={thStyle} />
          </tr>
        </thead>
        <tbody>
          {filteredRecords.map((voucher) => {
            const id = String(voucher.id);
            const type = asRecord(voucher.voucherType ?? voucher.voucher_type);
            return (
              <tr key={id}>
                <td style={tdStyle}>{String(voucher.voucherNo ?? voucher.voucher_no ?? id)}</td>
                <td style={tdStyle}>{datePart(voucher.voucherDate ?? voucher.voucher_date) || '—'}</td>
                <td style={tdStyle}>{String(type.name ?? config.title.replace(/s$/, ''))}</td>
                <td style={tdStyle}>{String(voucher.status ?? '—')}</td>
                <td style={tdStyle}>{String(voucher.remarks ?? '—')}</td>
                <td style={{ ...tdStyle, display: 'flex', gap: '0.35rem' }}>
                  <button type="button" style={secondaryButton} onClick={() => openEdit(id)}>Edit</button>
                  <button type="button" style={dangerStyle} onClick={() => deleteMutation.mutate(id)}>Delete</button>
                </td>
              </tr>
            );
          })}
          {!list.isLoading && filteredRecords.length === 0 ? (
            <tr>
              <td colSpan={6} style={{ ...tdStyle, color: 'var(--muted-foreground)' }}>No records yet.</td>
            </tr>
          ) : null}
        </tbody>
      </table>
    </div>
  );
}

export function StockMovementPage() {
  const voucherTypes = useQuery(voucherTypesQueryOptions());
  const [voucherCode, setVoucherCode] = useState('');
  const [from, setFrom] = useState('');
  const [to, setTo] = useState('');
  const [applied, setApplied] = useState<Record<string, string | undefined>>({});
  const movements = useQuery(stockMovementsQueryOptions(applied));
  const movementsData = (movements.data ?? []) as StockMovement[];

  return (
    <div>
      <h2 style={{ fontSize: '1.125rem', margin: 0 }}>{STOCK_DOCUMENT_CONFIGS.stock_movement.title}</h2>
      <p style={{ margin: '0.25rem 0 0.75rem', color: 'var(--muted-foreground)', fontSize: '0.85rem' }}>
        {STOCK_DOCUMENT_CONFIGS.stock_movement.description}
      </p>

      <form
        style={formGridStyle}
        onSubmit={(event) => {
          event.preventDefault();
          setApplied({ voucher_code: voucherCode || undefined, from: from || undefined, to: to || undefined });
        }}
      >
        <label style={labelStyle}>
          Voucher type
          <select style={fieldStyle} value={voucherCode} onChange={(event) => setVoucherCode(event.target.value)}>
            <option value="">All stock documents</option>
            {(voucherTypes.data ?? [])
              .filter((type) => ['DLNT', 'RCNT', 'OPNSK', 'CONV', 'TRNS', 'PHSK', 'MANJ'].includes(String(type.code ?? '').toUpperCase()))
              .map((type) => (
                <option key={String(type.id)} value={String(type.code ?? '')}>
                  {String(type.name ?? type.code)}
                </option>
              ))}
          </select>
        </label>
        <label style={labelStyle}>
          From date
          <input type="date" style={fieldStyle} value={from} onChange={(event) => setFrom(event.target.value)} />
        </label>
        <label style={labelStyle}>
          To date
          <input type="date" style={fieldStyle} value={to} onChange={(event) => setTo(event.target.value)} />
        </label>
        <div style={{ ...labelStyle, alignSelf: 'end' }}>
          <button type="submit" style={buttonStyle}>Apply filters</button>
        </div>
      </form>

      {movements.error ? <p style={{ color: 'var(--destructive)' }}>{erpErrorMessage(movements.error, 'Could not load stock movements.')}</p> : null}
      {movements.isLoading ? <p>Loading stock movements…</p> : null}

      <table style={tableStyle}>
        <thead>
          <tr>
            <th style={thStyle}>Date</th>
            <th style={thStyle}>Voucher</th>
            <th style={thStyle}>Document</th>
            <th style={thStyle}>Item</th>
            <th style={thStyle}>Location</th>
            <th style={thStyle}>Batch</th>
            <th style={thStyle}>Movement</th>
            <th style={thStyle}>Qty</th>
            <th style={thStyle}>Rate</th>
            <th style={thStyle}>Amount</th>
          </tr>
        </thead>
        <tbody>
          {movementsData.map((movement) => (
            <tr key={movement.id}>
              <td style={tdStyle}>{movement.voucherDate ?? '—'}</td>
              <td style={tdStyle}>{movement.voucherNo ?? '—'}</td>
              <td style={tdStyle}>{movement.voucherTypeName ?? movement.voucherTypeCode ?? '—'}</td>
              <td style={tdStyle}>{movement.itemName ?? '—'}</td>
              <td style={tdStyle}>{movement.storageUnitName ?? '—'}</td>
              <td style={tdStyle}>{movement.batchNo ?? '—'}</td>
              <td style={tdStyle}>{movement.movementType === 'out' ? 'Out' : 'In'}</td>
              <td style={tdStyle}>{Number(movement.actualQuantity ?? 0)}</td>
              <td style={tdStyle}>{Number(movement.rate ?? 0).toFixed(2)}</td>
              <td style={tdStyle}>{Number(movement.amount ?? 0).toFixed(2)}</td>
            </tr>
          ))}
          {!movements.isLoading && movementsData.length === 0 ? (
            <tr>
              <td colSpan={10} style={{ ...tdStyle, color: 'var(--muted-foreground)' }}>No stock movements found.</td>
            </tr>
          ) : null}
        </tbody>
      </table>
    </div>
  );
}

const formCardStyle: CSSProperties = { margin: '1rem 0', padding: '1rem', border: '1px solid var(--border)', borderRadius: '12px', background: 'var(--card)', display: 'flex', flexDirection: 'column', gap: '0.75rem' };
const formGridStyle: CSSProperties = { display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(160px, 1fr))', gap: '0.5rem' };
const entryRowStyle: CSSProperties = { display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(130px, 1fr))', gap: '0.5rem', padding: '0.65rem', border: '1px solid var(--border)', borderRadius: '10px', background: 'var(--background)' };
const sectionStyle: CSSProperties = { display: 'flex', flexDirection: 'column', gap: '0.55rem', padding: '0.75rem', border: '1px solid var(--border)', borderRadius: '10px', background: 'var(--card)' };
const sectionTitleStyle: CSSProperties = { margin: 0, fontSize: '0.86rem', fontWeight: 600 };
const hintStyle: CSSProperties = { margin: 0, fontSize: '0.78rem', color: 'var(--muted-foreground)' };
const inlineHintStyle: CSSProperties = { fontSize: '0.72rem', color: 'var(--muted-foreground)' };
const shortcutBarStyle: CSSProperties = { padding: '0.15rem 0.4rem', borderRadius: '6px', border: '1px solid var(--border)', fontSize: '0.7rem', color: 'var(--muted-foreground)' };
const summaryBarStyle: CSSProperties = { display: 'flex', flexWrap: 'wrap', justifyContent: 'space-between', gap: '0.5rem', padding: '0.55rem 0.7rem', borderRadius: '8px', border: '1px solid var(--border)', background: 'var(--muted)', fontSize: '0.8rem' };
const labelStyle: CSSProperties = { display: 'flex', flexDirection: 'column', gap: '0.25rem', fontSize: '0.78rem', color: 'var(--muted-foreground)' };
const fieldStyle: CSSProperties = { padding: '0.5rem 0.6rem', border: '1px solid var(--input)', borderRadius: '8px', fontSize: '0.85rem', background: 'var(--background)', color: 'var(--foreground)' };
const buttonStyle: CSSProperties = { padding: '0.55rem 1rem', background: 'var(--primary)', color: 'var(--primary-foreground)', border: 'none', borderRadius: '8px', cursor: 'pointer', fontWeight: 600 };
const secondaryButton: CSSProperties = { padding: '0.45rem 0.8rem', background: 'var(--background)', color: 'var(--foreground)', border: '1px solid var(--border)', borderRadius: '8px', cursor: 'pointer', fontSize: '0.8rem' };
const dangerStyle: CSSProperties = { padding: '0.45rem 0.8rem', background: 'var(--background)', color: 'var(--destructive)', border: '1px solid var(--destructive)', borderRadius: '8px', cursor: 'pointer', fontSize: '0.8rem' };
const tableStyle: CSSProperties = { width: '100%', borderCollapse: 'collapse', background: 'var(--card)', color: 'var(--card-foreground)', borderRadius: '8px', marginTop: '0.75rem' };
const thStyle: CSSProperties = { textAlign: 'left', padding: '0.6rem', borderBottom: '1px solid var(--border)', fontSize: '0.8rem', color: 'var(--muted-foreground)' };
const tdStyle: CSSProperties = { padding: '0.6rem', borderBottom: '1px solid var(--border)', fontSize: '0.85rem' };
function Kbd({ children }: { children: React.ReactNode }) {
  return <kbd style={{ padding: '0.05rem 0.28rem', border: '1px solid var(--border)', borderRadius: '4px', background: 'var(--background)', fontSize: '0.66rem', fontFamily: 'inherit' }}>{children}</kbd>;
}
