import type { AxiosInstance } from 'axios';
import { z } from 'zod';
import { type BaseModuleOption } from './base-modules';
import { StockMovementSchema, type PartyCreateInput, type StockItemCreateInput, type VoucherCreateInput, type StockDocumentPayload } from './models';
type ListParams = Record<string, string | number | boolean | undefined>;
/**
 * Typed client for the tenant ERP API (stock items, parties, vouchers,
 * fiscal years). Pass the app axios instance so auth and base URL are shared.
 */
export declare function createErpClient(http: AxiosInstance): {
    parties: {
        customers: (params?: ListParams) => Promise<{
            [x: string]: unknown;
            id: string;
            name: string;
            code?: string | null | undefined;
            email?: string | null | undefined;
            phone?: string | null | undefined;
            tax_number?: string | null | undefined;
            is_active?: number | boolean | null | undefined;
        }[]>;
        suppliers: (params?: ListParams) => Promise<{
            [x: string]: unknown;
            id: string;
            name: string;
            code?: string | null | undefined;
            email?: string | null | undefined;
            phone?: string | null | undefined;
            tax_number?: string | null | undefined;
            is_active?: number | boolean | null | undefined;
        }[]>;
        createCustomer: (input: PartyCreateInput) => Promise<{
            [x: string]: unknown;
            id: string;
            name: string;
            code?: string | null | undefined;
            email?: string | null | undefined;
            phone?: string | null | undefined;
            tax_number?: string | null | undefined;
            is_active?: number | boolean | null | undefined;
        }>;
        createSupplier: (input: PartyCreateInput) => Promise<{
            [x: string]: unknown;
            id: string;
            name: string;
            code?: string | null | undefined;
            email?: string | null | undefined;
            phone?: string | null | undefined;
            tax_number?: string | null | undefined;
            is_active?: number | boolean | null | undefined;
        }>;
        updateCustomer: (id: string, input: Partial<PartyCreateInput>) => Promise<{
            [x: string]: unknown;
            id: string;
            name: string;
            code?: string | null | undefined;
            email?: string | null | undefined;
            phone?: string | null | undefined;
            tax_number?: string | null | undefined;
            is_active?: number | boolean | null | undefined;
        }>;
        updateSupplier: (id: string, input: Partial<PartyCreateInput>) => Promise<{
            [x: string]: unknown;
            id: string;
            name: string;
            code?: string | null | undefined;
            email?: string | null | undefined;
            phone?: string | null | undefined;
            tax_number?: string | null | undefined;
            is_active?: number | boolean | null | undefined;
        }>;
        removeCustomer: (id: string) => Promise<void>;
        removeSupplier: (id: string) => Promise<void>;
    };
    stockItems: {
        list: (params?: ListParams) => Promise<{
            [x: string]: unknown;
            id: string;
            name: string;
            code?: string | null | undefined;
            unit?: string | null | undefined;
            category?: string | null | undefined;
            sale_price?: string | number | null | undefined;
            purchase_price?: string | number | null | undefined;
            is_active?: number | boolean | null | undefined;
        }[]>;
        get: (id: string) => Promise<{
            [x: string]: unknown;
            id: string;
            name: string;
            code?: string | null | undefined;
            unit?: string | null | undefined;
            category?: string | null | undefined;
            sale_price?: string | number | null | undefined;
            purchase_price?: string | number | null | undefined;
            is_active?: number | boolean | null | undefined;
        }>;
        create: (input: StockItemCreateInput) => Promise<{
            [x: string]: unknown;
            id: string;
            name: string;
            code?: string | null | undefined;
            unit?: string | null | undefined;
            category?: string | null | undefined;
            sale_price?: string | number | null | undefined;
            purchase_price?: string | number | null | undefined;
            is_active?: number | boolean | null | undefined;
        }>;
        update: (id: string, input: Partial<StockItemCreateInput>) => Promise<{
            [x: string]: unknown;
            id: string;
            name: string;
            code?: string | null | undefined;
            unit?: string | null | undefined;
            category?: string | null | undefined;
            sale_price?: string | number | null | undefined;
            purchase_price?: string | number | null | undefined;
            is_active?: number | boolean | null | undefined;
        }>;
        remove: (id: string) => Promise<void>;
    };
    vouchers: {
        list: (params?: ListParams) => Promise<{
            [x: string]: unknown;
            id: string | number;
            voucher_no?: string | null | undefined;
            voucher_date?: string | null | undefined;
            reference_no?: string | null | undefined;
            remarks?: string | null | undefined;
            status?: string | null | undefined;
            voucher_type_id?: string | number | null | undefined;
            fiscal_year_id?: string | number | null | undefined;
            company_id?: string | number | null | undefined;
        }[]>;
        get: (id: string) => Promise<{
            [x: string]: unknown;
            id: string | number;
            voucher_no?: string | null | undefined;
            voucher_date?: string | null | undefined;
            reference_no?: string | null | undefined;
            remarks?: string | null | undefined;
            status?: string | null | undefined;
            voucher_type_id?: string | number | null | undefined;
            fiscal_year_id?: string | number | null | undefined;
            company_id?: string | number | null | undefined;
        }>;
        create: (input: VoucherCreateInput) => Promise<{
            [x: string]: unknown;
            id: string | number;
            voucher_no?: string | null | undefined;
            voucher_date?: string | null | undefined;
            reference_no?: string | null | undefined;
            remarks?: string | null | undefined;
            status?: string | null | undefined;
            voucher_type_id?: string | number | null | undefined;
            fiscal_year_id?: string | number | null | undefined;
            company_id?: string | number | null | undefined;
        }>;
        update: (id: string, input: Partial<VoucherCreateInput>) => Promise<{
            [x: string]: unknown;
            id: string | number;
            voucher_no?: string | null | undefined;
            voucher_date?: string | null | undefined;
            reference_no?: string | null | undefined;
            remarks?: string | null | undefined;
            status?: string | null | undefined;
            voucher_type_id?: string | number | null | undefined;
            fiscal_year_id?: string | number | null | undefined;
            company_id?: string | number | null | undefined;
        }>;
        remove: (id: string) => Promise<void>;
        printUrl: (id: string) => string;
        openingStockStatus: () => Promise<{
            [x: string]: unknown;
        }>;
        previousYearClosing: () => Promise<{
            [x: string]: unknown;
        }>;
        stockMovements: (params?: ListParams) => Promise<z.infer<typeof StockMovementSchema>[]>;
        createStockDocument: (input: StockDocumentPayload) => Promise<{
            [x: string]: unknown;
            id: string | number;
            voucher_no?: string | null | undefined;
            voucher_date?: string | null | undefined;
            reference_no?: string | null | undefined;
            remarks?: string | null | undefined;
            status?: string | null | undefined;
            voucher_type_id?: string | number | null | undefined;
            fiscal_year_id?: string | number | null | undefined;
            company_id?: string | number | null | undefined;
        }>;
        updateStockDocument: (id: string, input: StockDocumentPayload) => Promise<{
            [x: string]: unknown;
            id: string | number;
            voucher_no?: string | null | undefined;
            voucher_date?: string | null | undefined;
            reference_no?: string | null | undefined;
            remarks?: string | null | undefined;
            status?: string | null | undefined;
            voucher_type_id?: string | number | null | undefined;
            fiscal_year_id?: string | number | null | undefined;
            company_id?: string | number | null | undefined;
        }>;
    };
    companies: {
        list: (params?: ListParams) => Promise<{
            [x: string]: unknown;
            id: string | number;
            name: string;
            code?: string | null | undefined;
        }[]>;
    };
    fiscalYears: {
        list: (params?: ListParams) => Promise<{
            [x: string]: unknown;
            id: string;
            name?: string | null | undefined;
            start_date?: string | null | undefined;
            end_date?: string | null | undefined;
            status?: string | null | undefined;
        }[]>;
        current: () => Promise<{
            [x: string]: unknown;
            id: string;
            name?: string | null | undefined;
            start_date?: string | null | undefined;
            end_date?: string | null | undefined;
            status?: string | null | undefined;
        }>;
        active: () => Promise<{
            [x: string]: unknown;
            id: string;
            name?: string | null | undefined;
            start_date?: string | null | undefined;
            end_date?: string | null | undefined;
            status?: string | null | undefined;
        }>;
    };
    baseModules: {
        list: (moduleKey: string, params?: ListParams) => Promise<{
            [x: string]: unknown;
            id: string | number;
        }[]>;
        get: (moduleKey: string, id: string) => Promise<{
            [x: string]: unknown;
            id: string | number;
        }>;
        create: (moduleKey: string, input: Record<string, unknown>) => Promise<{
            [x: string]: unknown;
            id: string | number;
        }>;
        update: (moduleKey: string, id: string, input: Record<string, unknown>) => Promise<{
            [x: string]: unknown;
            id: string | number;
        }>;
        remove: (moduleKey: string, id: string) => Promise<void>;
        config: (moduleKey: string, id: string) => Promise<Record<string, unknown>>;
        options: (endpoint: string) => Promise<BaseModuleOption[]>;
    };
};
export type ErpClient = ReturnType<typeof createErpClient>;
export {};
//# sourceMappingURL=client.d.ts.map