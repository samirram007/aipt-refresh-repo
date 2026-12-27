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

export const VoucherCreateSchema = z.object({
  voucher_date: z.string().min(1, 'Date is required'),
  voucher_type_id: z.coerce.number().int().min(1, 'Voucher type id is required'),
  status: z.string().trim().min(1, 'Status is required').max(50),
  fiscal_year_id: z.coerce.number().int().min(1, 'Fiscal year id is required'),
  company_id: z.coerce.number().int().min(1, 'Company id is required'),
  reference_no: z.string().max(255).optional(),
  remarks: z.string().max(255).optional(),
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
