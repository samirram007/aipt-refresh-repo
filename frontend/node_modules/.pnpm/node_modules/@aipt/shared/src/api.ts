import axios, { type AxiosError, type AxiosResponse, type InternalAxiosRequestConfig } from 'axios';
import { toast } from './ui/toast';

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

type RetryableConfig = InternalAxiosRequestConfig & { _retry?: boolean; _skipAuthRefresh?: boolean };

function applyTenantHeaders(headers: Record<string, string>) {
  if (typeof window === 'undefined') return;
  const hostname = window.location.hostname.toLowerCase();
  headers['X-Tenant-Domain'] = hostname;
  const parts = hostname.split('.');
  if (parts.length > 2) {
    headers['X-Tenant-Slug'] = parts[0];
  }
}

function clearSession() {
  localStorage.removeItem('token');
  localStorage.removeItem('tenant');
  localStorage.removeItem(SELECTED_COMPANY_STORAGE_KEY);
}

// Attach JWT token to requests automatically
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }

  // Derive tenant domain/slug from the browser hostname.
  if (typeof window !== 'undefined') {
    const headers: Record<string, string> = {};
    applyTenantHeaders(headers);
    Object.entries(headers).forEach(([key, value]) => {
      config.headers[key] = value;
    });
  }

  return config;
});

let refreshPromise: Promise<string | null> | null = null;

async function refreshAccessToken(): Promise<string | null> {
  const currentToken = localStorage.getItem('token');
  if (!currentToken) return null;

  const headers: Record<string, string> = {
    Authorization: `Bearer ${currentToken}`,
    'Content-Type': 'application/json',
  };
  applyTenantHeaders(headers);

  const baseURL = `${API_BASE_URL.replace(/\/$/, '')}/v1`;
  const response = await axios.post(`${baseURL}/auth/refresh`, {}, { headers });
  const payload = response.data;
  const nextToken: string | undefined = payload?.data?.token ?? payload?.token ?? payload?.accessToken;

  if (!nextToken) return null;
  localStorage.setItem('token', nextToken);
  return nextToken;
}

// Refresh an expired token once, then retry the original request.
api.interceptors.response.use(
  (response) => response,
  async (error: AxiosError) => {
    const status = error.response?.status;
    const message = String((error.response?.data as { message?: string } | undefined)?.message ?? '');
    const isDomainTokenError = status === 403 && message.toLowerCase().includes('token is not valid for this domain');
    const original = error.config as RetryableConfig | undefined;
    const url = original?.url ?? '';
    const isAuthCall = url.includes('/auth/login') || url.includes('/auth/register') || url.includes('/auth/refresh');

    if (status === 401 && original && !original._retry && !original._skipAuthRefresh && !isAuthCall && localStorage.getItem('token')) {
      original._retry = true;
      try {
        if (!refreshPromise) {
          refreshPromise = refreshAccessToken().finally(() => { refreshPromise = null; });
        }
        const nextToken = await refreshPromise;
        if (nextToken) {
          original.headers.Authorization = `Bearer ${nextToken}`;
          return api(original);
        }
      } catch {
        // Refresh failed. Clear the session below.
      }
    }

    if (status === 401 || isDomainTokenError) {
      const hadToken = !!localStorage.getItem('token');
      clearSession();

      if (hadToken && !isAuthCall) {
        toast.error('Session expired', 'Please sign in again.');
      }

      if ((isDomainTokenError || hadToken) && !isAuthCall && typeof window !== 'undefined' && !window.location.pathname.startsWith('/login')) {
        window.location.replace('/login');
      }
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

export function resolveAssetUrl(path?: string | null): string | null {
  if (!path) return null;
  if (/^https?:\/\//i.test(path) || path.startsWith('data:') || path.startsWith('blob:')) return path;
  if (path.startsWith('/api/')) {
    return `${API_BASE_URL.replace(/\/api\/?$/, '')}${path}`;
  }
  return path;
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
    updateProfile: (data: { name: string; email: string }) =>
      unwrap(api.put<{ message?: string; user?: User }>('/auth/profile', data)),
    uploadAvatar: (file: File) => {
      const formData = new FormData();
      formData.append('avatar', file);
      return unwrap(api.post<{ message?: string; user?: User }>('/auth/profile/avatar', formData));
    },
    removeAvatar: () => unwrap(api.delete<{ message?: string; user?: User }>('/auth/profile/avatar')),
    changePassword: (data: { current_password: string; new_password: string; new_password_confirmation: string }) =>
      unwrap(api.post('/auth/change-password', data)),
    refresh: () =>
      unwrap(api.post<{ data?: { token?: string }; token?: string }>('/auth/refresh', {}, { _skipAuthRefresh: true } as any)).then(
        (res) => res?.data?.token ?? res?.token ?? ''
      ),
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
      update: (companyId: string, data: {
        name?: string;
        code?: string;
        domain?: string | null;
        subdomain?: string | null;
        currency?: string;
        isActive?: boolean;
      }) => unwrap(api.patch<{ data: any }>(`/tenant/companies/${companyId}`, data)),
      remove: (companyId: string) =>
        unwrap(api.delete<{ data?: any }>(`/tenant/companies/${companyId}`)),
      restore: (companyId: string) =>
        unwrap(api.post<{ data: any }>(`/tenant/companies/${companyId}/restore`)),
      database: {
        start: (companyId: string, data: {
          databaseName?: string;
          fiscalYear?: number;
          fiscalYearName?: string;
          createFiscalYear?: boolean;
          startDate?: string;
          endDate?: string;
          timezone?: string;
        }) => unwrap(api.post<{ data: any }>(`/tenant/companies/${companyId}/database`, data)),
        update: (companyId: string, data: {
          databaseName?: string;
          timezone?: string;
        }) => unwrap(api.patch<{ data: any }>(`/tenant/companies/${companyId}/database`, data)),
        remove: (companyId: string) =>
          unwrap(api.delete<{ data: any }>(`/tenant/companies/${companyId}/database`)),
        backups: (companyId: string) =>
          unwrap(api.get<{ data: any[] }>(`/tenant/companies/${companyId}/database/backups`)),
        createBackup: (companyId: string) =>
          unwrap(api.post<{ data: any }>(`/tenant/companies/${companyId}/database/backups`)),
        restoreBackup: (companyId: string, backupId: string) =>
          unwrap(api.post<{ data: any }>(`/tenant/companies/${companyId}/database/backups/${backupId}/restore`)),
        downloadBackup: (companyId: string, backupId: string) =>
          api.get(`/tenant/companies/${companyId}/database/backups/${backupId}/download`, { responseType: 'blob' }).then((r) => r.data as Blob),
      },
      domains: {
        list: (companyId: string) =>
          unwrap(api.get<{ data: any[] }>(`/tenant/companies/${companyId}/domains`)),
        create: (companyId: string, data: { domain: string }) =>
          unwrap(api.post<{ data: any }>(`/tenant/companies/${companyId}/domains`, data)),
        remove: (companyId: string, domainId: string) =>
          unwrap(api.delete(`/tenant/companies/${companyId}/domains/${domainId}`)),
      },
      fiscalYears: {
        create: (companyId: string, data: {
          name?: string;
          year?: number;
          start_date?: string;
          end_date?: string;
          status?: 'open' | 'closed';
          isActive?: boolean;
        }) => unwrap(api.post<{ data: any }>(`/tenant/companies/${companyId}/fiscal-years`, data)),
      },
      modules: {
        list: (companyId: string) =>
          unwrap(api.get<{ data: any[] }>(`/tenant/companies/${companyId}/modules`)),
        update: (companyId: string, module: string, enabled: boolean) =>
          unwrap(api.patch<{ data: any }>(`/tenant/companies/${companyId}/modules/${encodeURIComponent(module)}`, { enabled })),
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

  companyDatabase: {
    backups: () => unwrap(api.get<{ data: any[] }>('/company/database/backups')),
    createBackup: () => unwrap(api.post<{ data: any }>('/company/database/backups')),
    restoreBackup: (backupId: string) =>
      unwrap(api.post<{ data: any }>(`/company/database/backups/${backupId}/restore`)),
    downloadBackup: (backupId: string) =>
      api.get(`/company/database/backups/${backupId}/download`, { responseType: 'blob' }).then((r) => r.data as Blob),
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
