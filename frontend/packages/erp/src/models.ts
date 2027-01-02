import { z } from 'zod';

export const PartySchema = z
  .object({
    id: z.string(),
    name: z.string(),
    code: z.string().nullable().optional(),
    email: z.string().nullable().optional(),
    phone: z.string().nullable().optional(),
    tax_number: z.string().nullable().optional(),
    is_active: z.union([z.boolean(), z.number()]).nullable().optional(),
  })
  .passthrough();
export type Party = z.infer<typeof PartySchema>;

export const PartyCreateSchema = z.object({
  name: z.string().trim().min(1, 'Name is required').max(255),
  code: z.string().trim().max(50).optional(),
  email: z.string().trim().email('Invalid email').optional().or(z.literal('')),
  phone: z.string().trim().max(50).optional(),
  tax_number: z.string().trim().max(50).optional(),
});
export type PartyCreateInput = z.infer<typeof PartyCreateSchema>;

export const StockItemSchema = z
  .object({
    id: z.string(),
    name: z.string(),
    code: z.string().nullable().optional(),
    unit: z.string().nullable().optional(),
    category: z.string().nullable().optional(),
    sale_price: z.union([z.number(), z.string()]).nullable().optional(),
    purchase_price: z.union([z.number(), z.string()]).nullable().optional(),
    is_active: z.union([z.boolean(), z.number()]).nullable().optional(),
  })
  .passthrough();
export type StockItem = z.infer<typeof StockItemSchema>;

export const StockItemCreateSchema = z.object({
  name: z.string().trim().min(1, 'Name is required').max(255),
  code: z.string().trim().max(50).optional(),
  unit: z.string().trim().max(50).optional(),
  category: z.string().trim().max(100).optional(),
  sale_price: z.coerce.number().min(0).optional(),
  purchase_price: z.coerce.number().min(0).optional(),
});
export type StockItemCreateInput = z.infer<typeof StockItemCreateSchema>;

export const VoucherSchema = z
  .object({
    id: z.union([z.string(), z.number()]),
    voucher_no: z.string().nullable().optional(),
    voucher_date: z.string().nullable().optional(),
    reference_no: z.string().nullable().optional(),
    remarks: z.string().nullable().optional(),
    status: z.string().nullable().optional(),
    voucher_type_id: z.union([z.string(), z.number()]).nullable().optional(),
    fiscal_year_id: z.union([z.string(), z.number()]).nullable().optional(),
    company_id: z.union([z.string(), z.number()]).nullable().optional(),
  })
  .passthrough();
export type Voucher = z.infer<typeof VoucherSchema>;

export const VoucherEntryLineSchema = z.object({
  id: z.string().optional(),
  account_ledger_id: z.string().trim().min(1, 'Ledger is required'),
  debit: z.coerce.number().min(0).optional(),
  credit: z.coerce.number().min(0).optional(),
  remarks: z.string().max(255).optional(),
  is_deleted: z.boolean().optional(),
});
export type VoucherEntryLineInput = z.infer<typeof VoucherEntryLineSchema>;

export const VoucherCreateSchema = z.object({
  voucher_date: z.string().min(1, 'Date is required'),
  voucher_type_id: z.string().trim().min(1, 'Voucher type is required'),
  status: z.string().trim().min(1, 'Status is required').max(50),
  fiscal_year_id: z.string().trim().min(1, 'Fiscal year is required'),
  company_id: z.string().trim().min(1, 'Company is required'),
  reference_no: z.string().max(255).optional(),
  reference_date: z.string().optional(),
  remarks: z.string().max(255).optional(),
  voucher_entries: z.array(VoucherEntryLineSchema).optional(),
});
export type VoucherCreateInput = z.infer<typeof VoucherCreateSchema>;

export const CompanyOptionSchema = z
  .object({
    id: z.union([z.string(), z.number()]),
    name: z.string(),
    code: z.string().nullable().optional(),
  })
  .passthrough();
export type CompanyOption = z.infer<typeof CompanyOptionSchema>;

export const FiscalYearSchema = z
  .object({
    id: z.string(),
    name: z.string().nullable().optional(),
    start_date: z.string().nullable().optional(),
    end_date: z.string().nullable().optional(),
    status: z.string().nullable().optional(),
  })
  .passthrough();
export type FiscalYear = z.infer<typeof FiscalYearSchema>;

export const StockStorageEntryInputSchema = z.object({
  storage_unit_id: z.string().trim().min(1, 'Storage location is required'),
  batch_no: z.string().trim().max(255).optional(),
  mfg_date: z.string().optional(),
  expiry_date: z.string().optional(),
  serial_no: z.string().trim().max(255).optional(),
  actual_quantity: z.coerce.number().positive('Quantity must be greater than zero'),
  billing_quantity: z.coerce.number().min(0).optional(),
  rate: z.coerce.number().min(0).optional(),
  discount_percentage: z.coerce.number().min(0).optional(),
  discount: z.coerce.number().min(0).optional(),
  amount: z.coerce.number().min(0).optional(),
  movement_type: z.enum(['in', 'out']).optional(),
  remarks: z.string().max(255).optional(),
});
export type StockStorageEntryInput = z.infer<typeof StockStorageEntryInputSchema>;

export const StockJournalEntryInputSchema = z.object({
  stock_item_id: z.string().trim().min(1, 'Stock item is required'),
  movement_type: z.enum(['in', 'out']).optional(),
  actual_quantity: z.coerce.number().positive('Quantity must be greater than zero'),
  billing_quantity: z.coerce.number().min(0).optional(),
  rate: z.coerce.number().min(0).optional(),
  discount_percentage: z.coerce.number().min(0).optional(),
  discount: z.coerce.number().min(0).optional(),
  amount: z.coerce.number().min(0).optional(),
  item_cost: z.coerce.number().min(0).optional(),
  stock_journal_storage_unit_entries: z.array(StockStorageEntryInputSchema).min(1, 'At least one storage location is required'),
});
export type StockJournalEntryInput = z.infer<typeof StockJournalEntryInputSchema>;

export const StockDocumentPayloadSchema = z.object({
  voucher_date: z.string().min(1, 'Date is required'),
  voucher_type_id: z.string().trim().min(1, 'Voucher type is required'),
  fiscal_year_id: z.string().trim().min(1, 'Fiscal year is required'),
  company_id: z.string().trim().min(1, 'Company is required'),
  status: z.string().trim().min(1).max(50).default('draft'),
  module: z.string().optional(),
  reference_no: z.string().max(255).optional(),
  remarks: z.string().max(255).optional(),
  party_ledger: z.object({ ledger_id: z.string().trim().min(1) }).optional(),
  transaction_ledger: z.object({ ledger_id: z.string().trim().min(1) }).optional(),
  stock_journal: z.object({
    journal_date: z.string().optional(),
    remarks: z.string().max(255).optional(),
    stock_journal_entries: z.array(StockJournalEntryInputSchema).min(1, 'Add at least one stock item entry'),
  }),
});
export type StockDocumentPayload = z.infer<typeof StockDocumentPayloadSchema>;

export const StockMovementSchema = z
  .object({
    id: z.string(),
    voucherId: z.string().nullable().optional(),
    voucherNo: z.string().nullable().optional(),
    voucherDate: z.string().nullable().optional(),
    voucherTypeCode: z.string().nullable().optional(),
    voucherTypeName: z.string().nullable().optional(),
    journalNo: z.string().nullable().optional(),
    journalType: z.string().nullable().optional(),
    movementType: z.string().nullable().optional(),
    stockItemId: z.string().nullable().optional(),
    itemName: z.string().nullable().optional(),
    storageUnitId: z.string().nullable().optional(),
    storageUnitName: z.string().nullable().optional(),
    batchNo: z.string().nullable().optional(),
    actualQuantity: z.union([z.number(), z.string()]).nullable().optional(),
    rate: z.union([z.number(), z.string()]).nullable().optional(),
    amount: z.union([z.number(), z.string()]).nullable().optional(),
    remarks: z.string().nullable().optional(),
  })
  .passthrough();
export type StockMovement = z.infer<typeof StockMovementSchema>;

export const VoucherTypeOptionSchema = z
  .object({
    id: z.union([z.string(), z.number()]),
    name: z.string(),
    code: z.string().nullable().optional(),
  })
  .passthrough();
export type VoucherTypeOption = z.infer<typeof VoucherTypeOptionSchema>;
