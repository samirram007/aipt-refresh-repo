import type { AxiosInstance } from 'axios';
import { z } from 'zod';
import { BaseModuleRecordSchema, type BaseModuleOption } from './base-modules';
import {
  CompanyOptionSchema,
  FiscalYearSchema,
  PartySchema,
  StockItemSchema,
  StockMovementSchema,
  StockDocumentPayloadSchema,
  VoucherSchema,
  type PartyCreateInput,
  type StockItemCreateInput,
  type VoucherCreateInput,
  type StockDocumentPayload,
} from './models';

const listOf = <T extends z.ZodTypeAny>(schema: T) => z.object({ data: z.array(schema) });
const itemOf = <T extends z.ZodTypeAny>(schema: T) => z.object({ data: schema });

type ListParams = Record<string, string | number | boolean | undefined>;

/**
 * Typed client for the tenant ERP API (stock items, parties, vouchers,
 * fiscal years). Pass the app axios instance so auth and base URL are shared.
 */
export function createErpClient(http: AxiosInstance) {
  const list = async <T extends z.ZodTypeAny>(path: string, schema: T, params?: ListParams): Promise<z.infer<T>[]> => {
    const response = await http.get(path, { params });
    return (listOf(schema).parse(response.data) as { data: z.infer<T>[] }).data;
  };

  const get = async <T extends z.ZodTypeAny>(path: string, schema: T): Promise<z.infer<T>> => {
    const response = await http.get(path);
    return (itemOf(schema).parse(response.data) as { data: z.infer<T> }).data;
  };

  const post = async <T extends z.ZodTypeAny>(path: string, body: unknown, schema: T): Promise<z.infer<T>> => {
    const response = await http.post(path, body);
    return (itemOf(schema).parse(response.data) as { data: z.infer<T> }).data;
  };

  const patch = async <T extends z.ZodTypeAny>(path: string, body: unknown, schema: T): Promise<z.infer<T>> => {
    const response = await http.patch(path, body);
    return (itemOf(schema).parse(response.data) as { data: z.infer<T> }).data;
  };

  return {
    parties: {
      customers: (params?: ListParams) => list('/customers', PartySchema, params),
      suppliers: (params?: ListParams) => list('/suppliers', PartySchema, params),
      createCustomer: (input: PartyCreateInput) => post('/customers', input, PartySchema),
      createSupplier: (input: PartyCreateInput) => post('/suppliers', input, PartySchema),
      updateCustomer: (id: string, input: Partial<PartyCreateInput>) => patch(`/customers/${id}`, input, PartySchema),
      updateSupplier: (id: string, input: Partial<PartyCreateInput>) => patch(`/suppliers/${id}`, input, PartySchema),
      removeCustomer: async (id: string) => {
        await http.delete(`/customers/${id}`);
      },
      removeSupplier: async (id: string) => {
        await http.delete(`/suppliers/${id}`);
      },
    },
    stockItems: {
      list: (params?: ListParams) => list('/stock_items', StockItemSchema, params),
      get: (id: string) => get(`/stock_items/${id}`, StockItemSchema),
      create: (input: StockItemCreateInput) => post('/stock_items', input, StockItemSchema),
      update: (id: string, input: Partial<StockItemCreateInput>) => patch(`/stock_items/${id}`, input, StockItemSchema),
      remove: async (id: string) => {
        await http.delete(`/stock_items/${id}`);
      },
    },
    vouchers: {
      list: (params?: ListParams) => list('/vouchers', VoucherSchema, params),
      get: (id: string) => get(`/vouchers/${id}`, VoucherSchema),
      create: (input: VoucherCreateInput) => post('/vouchers', input, VoucherSchema),
      update: (id: string, input: Partial<VoucherCreateInput>) => patch(`/vouchers/${id}`, input, VoucherSchema),
      remove: async (id: string) => {
        await http.delete(`/vouchers/${id}`);
      },
      printUrl: (id: string) => `/vouchers/${id}/print`,
      openingStockStatus: () => get('/vouchers/opening-stock/status', z.object({}).passthrough()),
      previousYearClosing: () => get('/vouchers/opening-stock/previous-year-closing', z.object({}).passthrough()),
      stockMovements: async (params?: ListParams): Promise<z.infer<typeof StockMovementSchema>[]> => {
        const response = await http.get('/stock-movements', { params });
        const raw = response.data?.data ?? response.data;
        return z.array(StockMovementSchema).parse(raw) as z.infer<typeof StockMovementSchema>[];
      },
      createStockDocument: async (input: StockDocumentPayload) => {
        const payload = StockDocumentPayloadSchema.parse(input);
        const response = await http.post('/vouchers', payload);
        return VoucherSchema.parse(response.data?.data ?? response.data);
      },
      updateStockDocument: async (id: string, input: StockDocumentPayload) => {
        const payload = StockDocumentPayloadSchema.parse(input);
        const response = await http.patch(`/vouchers/${id}`, payload);
        return VoucherSchema.parse(response.data?.data ?? response.data);
      },
    },
    companies: {
      list: (params?: ListParams) => list('/platform/companies', CompanyOptionSchema, params),
    },
    fiscalYears: {
      list: (params?: ListParams) => list('/fiscal_years', FiscalYearSchema, params),
      current: () => get('/fiscal_years/current', FiscalYearSchema),
      active: () => get('/fiscal_years/active', FiscalYearSchema),
    },
    baseModules: {
      list: (moduleKey: string, params?: ListParams) =>
        list(`/${moduleKey}`, BaseModuleRecordSchema, params),
      get: (moduleKey: string, id: string) => get(`/${moduleKey}/${id}`, BaseModuleRecordSchema),
      create: (moduleKey: string, input: Record<string, unknown>) =>
        post(`/${moduleKey}`, input, BaseModuleRecordSchema),
      update: (moduleKey: string, id: string, input: Record<string, unknown>) =>
        patch(`/${moduleKey}/${id}`, input, BaseModuleRecordSchema),
      remove: async (moduleKey: string, id: string) => {
        await http.delete(`/${moduleKey}/${id}`);
      },
      config: async (moduleKey: string, id: string) => {
        const response = await http.get(`/${moduleKey}/${id}/config`);
        return (response.data?.data ?? response.data) as Record<string, unknown>;
      },
      options: async (endpoint: string): Promise<BaseModuleOption[]> => {
        const response = await http.get(`/${endpoint}`);
        const raw = response.data?.data ?? response.data;
        const records = z.array(BaseModuleRecordSchema).parse(raw);
        return records.map((record) => ({
          value: String(record.id),
          label: String(record.name ?? record.title ?? record.label ?? record.code ?? record.id),
        }));
      },
    },
  };
}

export type ErpClient = ReturnType<typeof createErpClient>;
