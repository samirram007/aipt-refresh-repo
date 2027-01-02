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
export declare const VoucherEntryLineSchema: z.ZodObject<{
    id: z.ZodOptional<z.ZodString>;
    account_ledger_id: z.ZodString;
    debit: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    credit: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    remarks: z.ZodOptional<z.ZodString>;
    is_deleted: z.ZodOptional<z.ZodBoolean>;
}, z.core.$strip>;
export type VoucherEntryLineInput = z.infer<typeof VoucherEntryLineSchema>;
export declare const VoucherCreateSchema: z.ZodObject<{
    voucher_date: z.ZodString;
    voucher_type_id: z.ZodString;
    status: z.ZodString;
    fiscal_year_id: z.ZodString;
    company_id: z.ZodString;
    reference_no: z.ZodOptional<z.ZodString>;
    reference_date: z.ZodOptional<z.ZodString>;
    remarks: z.ZodOptional<z.ZodString>;
    voucher_entries: z.ZodOptional<z.ZodArray<z.ZodObject<{
        id: z.ZodOptional<z.ZodString>;
        account_ledger_id: z.ZodString;
        debit: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
        credit: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
        remarks: z.ZodOptional<z.ZodString>;
        is_deleted: z.ZodOptional<z.ZodBoolean>;
    }, z.core.$strip>>>;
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
export declare const StockStorageEntryInputSchema: z.ZodObject<{
    storage_unit_id: z.ZodString;
    batch_no: z.ZodOptional<z.ZodString>;
    mfg_date: z.ZodOptional<z.ZodString>;
    expiry_date: z.ZodOptional<z.ZodString>;
    serial_no: z.ZodOptional<z.ZodString>;
    actual_quantity: z.ZodCoercedNumber<unknown>;
    billing_quantity: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    rate: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    discount_percentage: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    discount: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    amount: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    movement_type: z.ZodOptional<z.ZodEnum<{
        in: "in";
        out: "out";
    }>>;
    remarks: z.ZodOptional<z.ZodString>;
}, z.core.$strip>;
export type StockStorageEntryInput = z.infer<typeof StockStorageEntryInputSchema>;
export declare const StockJournalEntryInputSchema: z.ZodObject<{
    stock_item_id: z.ZodString;
    movement_type: z.ZodOptional<z.ZodEnum<{
        in: "in";
        out: "out";
    }>>;
    actual_quantity: z.ZodCoercedNumber<unknown>;
    billing_quantity: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    rate: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    discount_percentage: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    discount: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    amount: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    item_cost: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    stock_journal_storage_unit_entries: z.ZodArray<z.ZodObject<{
        storage_unit_id: z.ZodString;
        batch_no: z.ZodOptional<z.ZodString>;
        mfg_date: z.ZodOptional<z.ZodString>;
        expiry_date: z.ZodOptional<z.ZodString>;
        serial_no: z.ZodOptional<z.ZodString>;
        actual_quantity: z.ZodCoercedNumber<unknown>;
        billing_quantity: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
        rate: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
        discount_percentage: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
        discount: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
        amount: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
        movement_type: z.ZodOptional<z.ZodEnum<{
            in: "in";
            out: "out";
        }>>;
        remarks: z.ZodOptional<z.ZodString>;
    }, z.core.$strip>>;
}, z.core.$strip>;
export type StockJournalEntryInput = z.infer<typeof StockJournalEntryInputSchema>;
export declare const StockDocumentPayloadSchema: z.ZodObject<{
    voucher_date: z.ZodString;
    voucher_type_id: z.ZodString;
    fiscal_year_id: z.ZodString;
    company_id: z.ZodString;
    status: z.ZodDefault<z.ZodString>;
    module: z.ZodOptional<z.ZodString>;
    reference_no: z.ZodOptional<z.ZodString>;
    remarks: z.ZodOptional<z.ZodString>;
    party_ledger: z.ZodOptional<z.ZodObject<{
        ledger_id: z.ZodString;
    }, z.core.$strip>>;
    transaction_ledger: z.ZodOptional<z.ZodObject<{
        ledger_id: z.ZodString;
    }, z.core.$strip>>;
    stock_journal: z.ZodObject<{
        journal_date: z.ZodOptional<z.ZodString>;
        remarks: z.ZodOptional<z.ZodString>;
        stock_journal_entries: z.ZodArray<z.ZodObject<{
            stock_item_id: z.ZodString;
            movement_type: z.ZodOptional<z.ZodEnum<{
                in: "in";
                out: "out";
            }>>;
            actual_quantity: z.ZodCoercedNumber<unknown>;
            billing_quantity: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
            rate: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
            discount_percentage: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
            discount: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
            amount: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
            item_cost: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
            stock_journal_storage_unit_entries: z.ZodArray<z.ZodObject<{
                storage_unit_id: z.ZodString;
                batch_no: z.ZodOptional<z.ZodString>;
                mfg_date: z.ZodOptional<z.ZodString>;
                expiry_date: z.ZodOptional<z.ZodString>;
                serial_no: z.ZodOptional<z.ZodString>;
                actual_quantity: z.ZodCoercedNumber<unknown>;
                billing_quantity: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
                rate: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
                discount_percentage: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
                discount: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
                amount: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
                movement_type: z.ZodOptional<z.ZodEnum<{
                    in: "in";
                    out: "out";
                }>>;
                remarks: z.ZodOptional<z.ZodString>;
            }, z.core.$strip>>;
        }, z.core.$strip>>;
    }, z.core.$strip>;
}, z.core.$strip>;
export type StockDocumentPayload = z.infer<typeof StockDocumentPayloadSchema>;
export declare const StockMovementSchema: z.ZodObject<{
    id: z.ZodString;
    voucherId: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    voucherNo: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    voucherDate: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    voucherTypeCode: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    voucherTypeName: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    journalNo: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    journalType: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    movementType: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    stockItemId: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    itemName: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    storageUnitId: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    storageUnitName: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    batchNo: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    actualQuantity: z.ZodOptional<z.ZodNullable<z.ZodUnion<readonly [z.ZodNumber, z.ZodString]>>>;
    rate: z.ZodOptional<z.ZodNullable<z.ZodUnion<readonly [z.ZodNumber, z.ZodString]>>>;
    amount: z.ZodOptional<z.ZodNullable<z.ZodUnion<readonly [z.ZodNumber, z.ZodString]>>>;
    remarks: z.ZodOptional<z.ZodNullable<z.ZodString>>;
}, z.core.$loose>;
export type StockMovement = z.infer<typeof StockMovementSchema>;
export declare const VoucherTypeOptionSchema: z.ZodObject<{
    id: z.ZodUnion<readonly [z.ZodString, z.ZodNumber]>;
    name: z.ZodString;
    code: z.ZodOptional<z.ZodNullable<z.ZodString>>;
}, z.core.$loose>;
export type VoucherTypeOption = z.infer<typeof VoucherTypeOptionSchema>;
//# sourceMappingURL=models.d.ts.map