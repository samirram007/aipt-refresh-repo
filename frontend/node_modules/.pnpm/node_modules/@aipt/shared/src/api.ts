import axios, { type AxiosResponse } from 'axios';
import type { Contact, Deal, Document, DocumentListMeta, DocumentMeta, Lead, Organization, Quotation, ShareableUser, TenantDomain, User } from './erp-types';

/**
 * API base URL per environment:
 * - local/development/test: VITE_API_BASE_URL from env files
 * - production: relative /api by default (same-origin), override with VITE_API_BASE_URL
 */
export const API_BASE_URL = import.meta.env.VITE_API_BASE_URL ?? (import.meta.env.PROD
  ? '/api'
  : `${window.location.protocol}//${window.location.hostname}:8000/api`);

export const api = axios.create({
  baseURL: `${API_BASE_URL.replace(/\/$/, '')}/v1`,
  headers: { 'Content-Type': 'application/json' },
});

// Attach JWT token to requests automatically
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }

  // Derive tenant slug from subdomain (e.g. sunrise.demo.localhost -> sunrise)
  // and send it as X-Tenant-Slug so the API resolves the tenant.
  if (typeof window !== 'undefined') {
    const parts = window.location.hostname.toLowerCase().split('.');
    if (parts.length > 2) {
      config.headers['X-Tenant-Slug'] = parts[0];
    }
  }

  return config;
});

// Handle 401 responses by clearing stored credentials
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('token');
      localStorage.removeItem('organization');
    }
    return Promise.reject(error);
  }
);

function unwrap<T>(promise: Promise<AxiosResponse<T>>) {
  return promise.then((r) => r.data);
}

function appendFormFields(formData: FormData, data: Record<string, any>) {
  Object.entries(data).forEach(([key, value]) => {
    if (value === undefined || value === null || value === '' || key === 'file') return;
    if (typeof value === 'boolean' || typeof value === 'number') {
      formData.append(key, String(value));
    } else {
      formData.append(key, value as string);
    }
  });
}

export const API = {
  baseURL: API_BASE_URL,

  auth: {
    login: (data: { email: string; password: string }) => unwrap(api.post<{ token?: string; accessToken?: string; user?: User; organization?: Organization }>('/auth/login', data)),
    register: (data: {
      name: string;
      email: string;
      password: string;
      passwordConfirmation: string;
      organizationName: string;
      organizationSlug: string;
      fiscalYear: number;
      domain?: string | null;
      plan?: string | null;
    }) => unwrap(api.post<{
      token?: string;
      accessToken?: string;
      user?: User;
      organization?: Organization;
      domain?: string;
      domainUrl?: string;
      database?: string;
    }>('/auth/register', data)),
    logout: () => unwrap(api.post('/auth/logout')),
    me: () => unwrap(api.get<{ user: User; organization?: Organization }>('/auth/me')),
    refresh: () => unwrap(api.post('/auth/refresh')),
  },

  platform: {
    company: () => unwrap(api.get<{ data: any }>('/platform/company')),
    domains: {
      list: () => unwrap(api.get<{ data: TenantDomain[] }>('/platform/domains')),
      create: (data: { domain: string }) => unwrap(api.post<{ data: TenantDomain }>('/platform/domains', data)),
      remove: (id: string) => unwrap(api.delete(`/platform/domains/${id}`)),
      check: (domain: string) => unwrap(api.get<{ data: { domain: string; available: boolean } }>('/platform/domains/check', { params: { domain } })),
    },
    companies: {
      list: (params?: Record<string, any>) => unwrap(api.get<{ data: any[] }>('/platform/companies', { params })),
      create: (data: { name: string; code: string; currency?: string; isActive?: boolean }) => unwrap(api.post('/platform/companies', data)),
    },
  },

  documents: {
    meta: () => unwrap(api.get<{ data: DocumentMeta }>('/documents/meta')),
    list: (params?: Record<string, any>) => unwrap(api.get<{ data: Document[]; meta: DocumentListMeta }>('/documents', { params })),
    get: (id: string) => unwrap(api.get<{ data: Document }>(`/documents/${id}`)),
    create: (data: Record<string, any>, file?: File | null) => {
      if (file) {
        const formData = new FormData();
        appendFormFields(formData, data);
        formData.append('file', file);
        return unwrap(api.post<{ data: Document }>('/documents', formData));
      }
      return unwrap(api.post<{ data: Document }>('/documents', data));
    },
    update: (id: string, data: Record<string, any>, file?: File | null) => {
      if (file) {
        const formData = new FormData();
        formData.append('_method', 'PATCH');
        appendFormFields(formData, data);
        formData.append('file', file);
        return unwrap(api.post<{ data: Document }>(`/documents/${id}`, formData));
      }
      return unwrap(api.patch<{ data: Document }>(`/documents/${id}`, data));
    },
    uploadFile: (id: string, file: File) => {
      const formData = new FormData();
      formData.append('file', file);
      return unwrap(api.post<{ data: Document }>(`/documents/${id}/file`, formData));
    },
    changeStatus: (id: string, documentStatus: string) => unwrap(api.patch<{ data: Document }>(`/documents/${id}/status`, { documentStatus })),
    remove: (id: string) => unwrap(api.delete(`/documents/${id}`)),
    download: (id: string) => api.get(`/documents/${id}/download`, { responseType: 'blob' }).then((r) => r.data as Blob),
    shareableUsers: (search?: string) => unwrap(api.get<{ data: ShareableUser[] }>('/documents/shareable-users', { params: { search } })),
    shares: {
      list: (documentId: string) => unwrap(api.get<{ data: Document['shares'] }>(`/documents/${documentId}/users`)),
      add: (documentId: string, data: { userId: string; accessLevel?: string }) => unwrap(api.post<{ data: any }>(`/documents/${documentId}/users`, data)),
      update: (documentId: string, userId: string, data: { accessLevel: string }) => unwrap(api.patch<{ data: any }>(`/documents/${documentId}/users/${userId}`, data)),
      remove: (documentId: string, userId: string) => unwrap(api.delete(`/documents/${documentId}/users/${userId}`)),
    },
  },

  crm: {
    contacts: {
      list: (params?: Record<string, any>) => unwrap(api.get<{ data: Contact[] }>('/crm/contacts', { params })),
      create: (data: any) => unwrap(api.post('/crm/contacts', data)),
      update: (id: string, data: any) => unwrap(api.put(`/crm/contacts/${id}`, data)),
      remove: (id: string | number) => unwrap(api.delete(`/crm/contacts/${id}`)),
    },
    leads: {
      list: (params?: Record<string, any>) => unwrap(api.get<{ data: Lead[] }>('/crm/leads', { params })),
      create: (data: any) => unwrap(api.post('/crm/leads', data)),
      update: (id: string, data: any) => unwrap(api.put(`/crm/leads/${id}`, data)),
      remove: (id: string) => unwrap(api.delete(`/crm/leads/${id}`)),
      qualify: (id: string, data: any = {}) => unwrap(api.post(`/crm/leads/${id}/qualify`, data)),
      convert: (id: string, data: { company_id: string; customer_code?: string; idempotency_key?: string }) => unwrap(api.post(`/crm/leads/${id}/convert`, data)),
    },
    opportunities: {
      list: (params?: Record<string, any>) => unwrap(api.get<{ data: any[] }>('/crm/opportunities', { params })),
      create: (data: any) => unwrap(api.post('/crm/opportunities', data)),
      update: (id: string, data: any) => unwrap(api.put(`/crm/opportunities/${id}`, data)),
      remove: (id: string) => unwrap(api.delete(`/crm/opportunities/${id}`)),
      submitOrder: (id: string, data: any, idempotencyKey?: string) => unwrap(api.post(`/crm/opportunities/${id}/submit-order`, data, idempotencyKey ? { headers: { 'Idempotency-Key': idempotencyKey } } : undefined)),
    },
    deals: {
      list: (params?: Record<string, any>) => unwrap(api.get<{ data: Deal[] }>('/crm/deals', { params })),
      create: (data: any) => unwrap(api.post('/crm/deals', data)),
      update: (id: string, data: any) => unwrap(api.put(`/crm/deals/${id}`, data)),
      remove: (id: string) => unwrap(api.delete(`/crm/deals/${id}`)),
    },
    quotations: {
      list: (params?: Record<string, any>) => unwrap(api.get<{ data: Quotation[] }>('/crm/quotations', { params })),
      create: (data: any) => unwrap(api.post('/crm/quotations', data)),
      update: (id: string, data: any) => unwrap(api.put(`/crm/quotations/${id}`, data)),
      approve: (id: string) => unwrap(api.post(`/crm/quotations/${id}/approve`)),
      accept: (id: string) => unwrap(api.post(`/crm/quotations/${id}/accept`)),
      revise: (id: string, data: any) => unwrap(api.post(`/crm/quotations/${id}/revise`, data)),
      remove: (id: string) => unwrap(api.delete(`/crm/quotations/${id}`)),
    },
    activities: {
      list: (params?: Record<string, any>) => unwrap(api.get<{ data: any[] }>('/crm/activities', { params })),
      create: (data: any) => unwrap(api.post('/crm/activities', data)),
      update: (id: string, data: any) => unwrap(api.put(`/crm/activities/${id}`, data)),
      complete: (id: string) => unwrap(api.post(`/crm/activities/${id}/complete`)),
      remove: (id: string) => unwrap(api.delete(`/crm/activities/${id}`)),
    },
    timeline: {
      forCustomer: (customerId: string) => unwrap(api.get<{ data: any[]; erp: any }>(`/crm/customers/${customerId}/timeline`)),
      forContact: (contactId: string) => unwrap(api.get<{ data: any[] }>(`/crm/customers/${contactId}/timeline`)),
      forDeal: (dealId: string) => unwrap(api.get<{ data: any[] }>(`/crm/customers/${dealId}/timeline`)),
    },
    submitOrder: (dealId: string, data: any = {}) => unwrap(api.post(`/crm/opportunities/${dealId}/submit-order`, data)),
  },

  integrations: {
    customers: {
      list: (params?: Record<string, any>) => unwrap(api.get<{ data: any[] }>('/integrations/erp/customers', { params })),
      create: (data: any) => unwrap(api.post('/integrations/erp/customers', data)),
    },
    products: {
      list: (params?: Record<string, any>) => unwrap(api.get<{ data: any[] }>('/integrations/erp/products', { params })),
      create: (data: any) => unwrap(api.post('/integrations/erp/products', data)),
    },
    priceLists: {
      list: (params?: Record<string, any>) => unwrap(api.get<{ data: any[] }>('/integrations/erp/price-lists', { params })),
    },
    inventory: {
      availability: (params?: Record<string, any>) => unwrap(api.get<{ data: any[] }>('/integrations/erp/inventory/availability', { params })),
      set: (data: any) => unwrap(api.post('/integrations/erp/inventory', data)),
    },
    fiscalYears: {
      create: (data: any) => unwrap(api.post('/integrations/erp/fiscal-years', data)),
    },
    salesOrders: {
      list: (params?: Record<string, any>) => unwrap(api.get<{ data: any[] }>('/integrations/erp/sales-orders', { params })),
      create: (data: any, idempotencyKey?: string) => unwrap(api.post('/integrations/erp/sales-orders', data, idempotencyKey ? { headers: { 'Idempotency-Key': idempotencyKey } } : undefined)),
      get: (id: string) => unwrap(api.get<{ data: any }>(`/integrations/erp/sales-orders/${id}`)),
    },
    invoices: {
      list: (params?: Record<string, any>) => unwrap(api.get<{ data: any[] }>('/integrations/erp/invoices', { params })),
      create: (data: any) => unwrap(api.post('/integrations/erp/invoices', data)),
      post: (id: string, data: any = {}) => unwrap(api.post(`/integrations/erp/invoices/${id}/post`, data)),
      cancel: (id: string, data: any = {}) => unwrap(api.post(`/integrations/erp/invoices/${id}/cancel`, data)),
      get: (id: string) => unwrap(api.get<{ data: any }>(`/integrations/erp/invoices/${id}`)),
    },
    payments: {
      list: (params?: Record<string, any>) => unwrap(api.get<{ data: any[] }>('/integrations/erp/payments', { params })),
      create: (data: any) => unwrap(api.post('/integrations/erp/payments', data)),
      allocate: (id: string, invoiceId: string) => unwrap(api.post(`/integrations/erp/payments/${id}/allocate`, { invoice_id: invoiceId })),
      reverse: (id: string) => unwrap(api.post(`/integrations/erp/payments/${id}/reverse`)),
      get: (id: string) => unwrap(api.get<{ data: any }>(`/integrations/erp/payments/${id}`)),
    },
    deliveries: {
      create: (data: any) => unwrap(api.post('/integrations/erp/deliveries', data)),
      updateStatus: (id: string, data: { status: 'dispatched' | 'delivered' | 'failed'; reason?: string }) => unwrap(api.post(`/integrations/erp/deliveries/${id}/status`, data)),
    },
  },
};
