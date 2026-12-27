import type { AxiosInstance } from 'axios';
import { z } from 'zod';
import {
  ActivitySchema,
  ContactSchema,
  LeadSchema,
  OpportunitySchema,
  QuotationSchema,
  type LeadCreateInput,
  type ContactCreateInput,
  type OpportunityCreateInput,
  type ActivityCreateInput,
} from './models';

const listOf = <T extends z.ZodTypeAny>(schema: T) => z.object({ data: z.array(schema) });
const itemOf = <T extends z.ZodTypeAny>(schema: T) => z.object({ data: schema });

type ListParams = Record<string, string | number | boolean | undefined>;

/**
 * Typed client for the tenant CRM API (`/api/v1/crm`).
 * Pass the app axios instance so auth headers and base URL are shared.
 */
export function createCrmClient(http: AxiosInstance) {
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
    leads: {
      list: (params?: ListParams) => list('/crm/leads', LeadSchema, params),
      get: (id: string) => get(`/crm/leads/${id}`, LeadSchema),
      create: (input: LeadCreateInput) => post('/crm/leads', input, LeadSchema),
      update: (id: string, input: Partial<LeadCreateInput>) => patch(`/crm/leads/${id}`, input, LeadSchema),
      qualify: (id: string, score?: number, notes?: string) => post(`/crm/leads/${id}/qualify`, { score, notes }, LeadSchema),
      convert: (id: string, companyId?: string) =>
        post(`/crm/leads/${id}/convert`, companyId ? { company_id: companyId } : {}, LeadSchema),
      remove: async (id: string) => {
        await http.delete(`/crm/leads/${id}`);
      },
    },
    contacts: {
      list: (params?: ListParams) => list('/crm/contacts', ContactSchema, params),
      get: (id: string) => get(`/crm/contacts/${id}`, ContactSchema),
      create: (input: ContactCreateInput) => post('/crm/contacts', input, ContactSchema),
      remove: async (id: string) => {
        await http.delete(`/crm/contacts/${id}`);
      },
    },
    opportunities: {
      list: (params?: ListParams) => list('/crm/opportunities', OpportunitySchema, params),
      get: (id: string) => get(`/crm/opportunities/${id}`, OpportunitySchema),
      create: (input: OpportunityCreateInput) => post('/crm/opportunities', input, OpportunitySchema),
      submitOrder: (id: string, body: Record<string, unknown>) => post(`/crm/opportunities/${id}/submit-order`, body, OpportunitySchema),
      remove: async (id: string) => {
        await http.delete(`/crm/opportunities/${id}`);
      },
    },
    quotations: {
      list: (params?: ListParams) => list('/crm/quotations', QuotationSchema, params),
      get: (id: string) => get(`/crm/quotations/${id}`, QuotationSchema),
      approve: (id: string) => post(`/crm/quotations/${id}/approve`, {}, QuotationSchema),
      accept: (id: string) => post(`/crm/quotations/${id}/accept`, {}, QuotationSchema),
    },
    activities: {
      list: (params?: ListParams) => list('/crm/activities', ActivitySchema, params),
      create: (input: ActivityCreateInput) => post('/crm/activities', input, ActivitySchema),
      complete: (id: string, body: Record<string, unknown> = {}) => post(`/crm/activities/${id}/complete`, body, ActivitySchema),
    },
  };
}

export type CrmClient = ReturnType<typeof createCrmClient>;
