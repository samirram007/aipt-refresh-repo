import axios, { type AxiosResponse } from 'axios';

export { default as axios } from 'axios';
export { AxiosError } from 'axios';
import type { AuthCompany, AuthUserFiscalYear, Document, DocumentListMeta, DocumentMeta, Tenant, ShareableUser, TenantDomain, User } from './erp-types';

/**
 * API base URL per environment:
 * - local/development/test: VITE_API_BASE_URL from env files
 * - production: relative /api by default (same-origin), override with VITE_API_BASE_URL
 */
export const API_BASE_URL = import.meta.env.VITE_API_BASE_URL ?? (import.meta.env.PROD
  ? '/api'
  : `${window.location.protocol}//${window.location.hostname}:8000/api`);

export const SELECTED_COMPANY_STORAGE_KEY = 'company_id';

export function getSelectedCompanyId(): string | null {
  if (typeof localStorage === 'undefined') return null;
  return localStorage.getItem(SELECTED_COMPANY_STORAGE_KEY);
}

export function setSelectedCompanyId(companyId: string | null): void {
  if (typeof localStorage === 'undefined') return;
  if (companyId) {
    localStorage.setItem(SELECTED_COMPANY_STORAGE_KEY, companyId);
  } else {
    localStorage.removeItem(SELECTED_COMPANY_STORAGE_KEY);
  }
}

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
      localStorage.removeItem('tenant');
      localStorage.removeItem(SELECTED_COMPANY_STORAGE_KEY);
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
    login: (data: { email: string; password: string }) => unwrap(api.post<{ token?: string; accessToken?: string; user?: User; tenant?: Tenant; company?: AuthCompany | null; userFiscalYear?: AuthUserFiscalYear | null }>('/auth/login', data)),
    register: (data: {
      name: string;
      email: string;
      password: string;
      passwordConfirmation: string;
      tenantName?: string;
      tenantSlug?: string;
      fiscalYear?: number;
      domain?: string | null;
      plan?: string | null;
    }) => unwrap(api.post<{
      token?: string;
      accessToken?: string;
      user?: User;
      tenant?: Tenant;
      domain?: string;
      domainUrl?: string;
      database?: string;
    }>('/auth/register', data)),
    logout: () => unwrap(api.post('/auth/logout')),
    me: () => unwrap(api.get<{ user: User; tenant?: Tenant; company?: AuthCompany | null; userFiscalYear?: AuthUserFiscalYear | null }>('/auth/me')),
    changePassword: (data: { current_password: string; new_password: string; new_password_confirmation: string }) =>
      unwrap(api.post('/auth/change-password', data)),
    refresh: () => unwrap(api.post('/auth/refresh')),
  },

  userFiscalYears: {
    create: (data: { fiscal_year_id: string; start_date?: string; end_date?: string }) =>
      unwrap(api.post<{ data: AuthUserFiscalYear }>('/user_fiscal_years', data)),
  },

  currencies: {
    list: () => unwrap(api.get<{ data: any[] }>('/currencies')),
  },

  platform: {
    auth: {
      login: (data: { email: string; password: string }) => unwrap(api.post<{ token?: string; accessToken?: string; user?: any }>('/platform/auth/login', data)),
    },
    company: () => unwrap(api.get<{ data: any }>('/tenant/companies')),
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

  tenant: {
    auth: {
      login: (data: 
        { email: string; password: string 
          
        }) => unwrap(api.post<{ token?: string; accessToken?: string; user?: any; tenant?: any }>('/tenants/auth/login', data)),
      register: (data: { name: string; email: string; password: string; passwordConfirmation: string }) => unwrap(api.post<{ token?: string; accessToken?: string; user?: any; tenant?: any }>('/tenants/auth/register', data)),
      logout: () => unwrap(api.post('/tenants/auth/logout')),
      me: () => unwrap(api.get<{ tenant?: Tenant }>('/tenants/auth/me')),
    },
 
    companies: {
      list: () => unwrap(api.get<{ data: any[] }>('/tenant/companies')),
      create: (data: {
        name: string;
        code: string;
        domain?: string;
        currency?: string;
        isActive?: boolean; 
      }) => unwrap(api.post<{ data: any }>('/tenant/companies', data)),
      domains: {
        list: (companyId: string) =>
          unwrap(api.get<{ data: any[] }>(`/tenant/companies/${companyId}/domains`)),
        create: (companyId: string, data: { domain: string }) =>
          unwrap(api.post<{ data: any }>(`/tenant/companies/${companyId}/domains`, data)),
        remove: (companyId: string, domainId: string) =>
          unwrap(api.delete(`/tenant/companies/${companyId}/domains/${domainId}`)),
      },
    },
    modules: {
      list: () => unwrap(api.get<{ data: any[] }>('/tenant/modules')),
      update: (module: string, enabled: boolean) =>
        unwrap(api.patch<{ data: any }>(`/tenant/modules/${encodeURIComponent(module)}`, { enabled })),
    },
    domain: {
      update: (data: { domain: string }) =>
        unwrap(api.put<{ data: any }>('/tenant/domain', data)),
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
