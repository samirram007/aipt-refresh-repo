import { z } from 'zod';
export declare const PartySchema: z.ZodObject<{
    id: z.ZodString;
    name: z.ZodString;
    code: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    email: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    phone: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    tax_number: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    is_active: z.ZodOptional<z.ZodNullable<z.ZodUnion<readonly [z.ZodBoolean, z.ZodNumber]>>>;
}, z.core.$loose>;
export type Party = z.infer<typeof PartySchema>;
export declare const PartyCreateSchema: z.ZodObject<{
    name: z.ZodString;
    code: z.ZodOptional<z.ZodString>;
    email: z.ZodUnion<[z.ZodOptional<z.ZodString>, z.ZodLiteral<"">]>;
    phone: z.ZodOptional<z.ZodString>;
    tax_number: z.ZodOptional<z.ZodString>;
}, z.core.$strip>;
export type PartyCreateInput = z.infer<typeof PartyCreateSchema>;
export declare const StockItemSchema: z.ZodObject<{
    id: z.ZodString;
    name: z.ZodString;
    code: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    unit: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    category: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    sale_price: z.ZodOptional<z.ZodNullable<z.ZodUnion<readonly [z.ZodNumber, z.ZodString]>>>;
    purchase_price: z.ZodOptional<z.ZodNullable<z.ZodUnion<readonly [z.ZodNumber, z.ZodString]>>>;
    is_active: z.ZodOptional<z.ZodNullable<z.ZodUnion<readonly [z.ZodBoolean, z.ZodNumber]>>>;
}, z.core.$loose>;
export type StockItem = z.infer<typeof StockItemSchema>;
export declare const StockItemCreateSchema: z.ZodObject<{
    name: z.ZodString;
    code: z.ZodOptional<z.ZodString>;
    unit: z.ZodOptional<z.ZodString>;
    category: z.ZodOptional<z.ZodString>;
    sale_price: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    purchase_price: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
}, z.core.$strip>;
export type StockItemCreateInput = z.infer<typeof StockItemCreateSchema>;
export declare const VoucherSchema: z.ZodObject<{
    id: z.ZodUnion<readonly [z.ZodString, z.ZodNumber]>;
    voucher_no: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    voucher_date: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    reference_no: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    remarks: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    status: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    voucher_type_id: z.ZodOptional<z.ZodNullable<z.ZodUnion<readonly [z.ZodString, z.ZodNumber]>>>;
    fiscal_year_id: z.ZodOptional<z.ZodNullable<z.ZodUnion<readonly [z.ZodString, z.ZodNumber]>>>;
    company_id: z.ZodOptional<z.ZodNullable<z.ZodUnion<readonly [z.ZodString, z.ZodNumber]>>>;
}, z.core.$loose>;
export type Voucher = z.infer<typeof VoucherSchema>;
export declare const VoucherCreateSchema: z.ZodObject<{
    voucher_date: z.ZodString;
    voucher_type_id: z.ZodCoercedNumber<unknown>;
    status: z.ZodString;
    fiscal_year_id: z.ZodCoercedNumber<unknown>;
    company_id: z.ZodCoercedNumber<unknown>;
    reference_no: z.ZodOptional<z.ZodString>;
    remarks: z.ZodOptional<z.ZodString>;
}, z.core.$strip>;
export type VoucherCreateInput = z.infer<typeof VoucherCreateSchema>;
export declare const CompanyOptionSchema: z.ZodObject<{
    id: z.ZodUnion<readonly [z.ZodString, z.ZodNumber]>;
    name: z.ZodString;
    code: z.ZodOptional<z.ZodNullable<z.ZodString>>;
}, z.core.$loose>;
export type CompanyOption = z.infer<typeof CompanyOptionSchema>;
export declare const FiscalYearSchema: z.ZodObject<{
    id: z.ZodString;
    name: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    start_date: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    end_date: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    status: z.ZodOptional<z.ZodNullable<z.ZodString>>;
}, z.core.$loose>;
export type FiscalYear = z.infer<typeof FiscalYearSchema>;
//# sourceMappingURL=models.d.ts.map