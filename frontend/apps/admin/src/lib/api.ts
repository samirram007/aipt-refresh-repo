import {
  PlatformUserCreateSchema,
  PlatformUserItemResponseSchema,
  PlatformUserListResponseSchema,
  PlatformUserLoginResponseSchema,
  PlatformUserMeResponseSchema,
  PlatformUserUpdateSchema,
  PlatformCompanyCreateSchema,
  PlatformCompanyItemResponseSchema,
  PlatformCompanyModuleListResponseSchema,
  PlatformCompanyModuleUpdateResponseSchema,
  PlatformCompanyUpdateSchema,
  PlatformCompanyUserCreateSchema,
  PlatformCompanyUserItemResponseSchema,
  PlatformCompanyUserListResponseSchema,
  PlatformDashboardResponseSchema,
  PlatformDomainCreateSchema,
  PlatformDomainItemResponseSchema,
  PlatformFiscalYearCreateSchema,
  PlatformFiscalYearItemResponseSchema,
  PlatformFiscalYearUpdateSchema,
  PlatformOrganizationCreateSchema,
  PlatformModuleItemResponseSchema,
  PlatformOrganizationDetailResponseSchema,
  PlatformOrganizationListResponseSchema,
  type PlatformUser,
  type PlatformUserCreateInput,
  type PlatformUserLoginInput,
  type PlatformUserLoginResponse,
  type PlatformUserUpdateInput,
  type PlatformCompany,
  type PlatformCompanyCreateInput,
  type PlatformCompanyModule,
  type PlatformCompanyUpdateInput,
  type PlatformCompanyUser,
  type PlatformCompanyUserCreateInput,
  type PlatformDashboard,
  type PlatformDomain,
  type PlatformFiscalYear,
  type PlatformFiscalYearCreateInput,
  type PlatformFiscalYearUpdateInput,
  type PlatformOrganizationCreateInput,
  type PlatformOrganizationDetail,
  type PlatformOrganizationListResponse,
  type PlatformOrganizationUpdateInput,
  type UniqueQuantityCode as PlatformUniqueQuantityCode,
  type UniqueQuantityCodeCreateInput as PlatformUniqueQuantityCodeCreateInput,
  type UniqueQuantityCodeUpdateInput as PlatformUniqueQuantityCodeUpdateInput,
  UniqueQuantityCodeCreateSchema as PlatformUniqueQuantityCodeCreateSchema,
  UniqueQuantityCodeItemResponseSchema as PlatformUniqueQuantityCodeItemResponseSchema,
  UniqueQuantityCodeListResponseSchema as PlatformUniqueQuantityCodeListResponseSchema,
  UniqueQuantityCodeUpdateSchema as PlatformUniqueQuantityCodeUpdateSchema,
} from '@aipt/shared';
import axios, { AxiosError } from 'axios';
import type { ZodType } from 'zod';
import { authStore } from './auth';

const baseUrl = (import.meta.env.VITE_API_BASE_URL ?? '/api').replace(/\/$/, '');

export const http = axios.create({
  baseURL: `${baseUrl}/v1`,
  headers: { 'Content-Type': 'application/json' },
});

http.interceptors.request.use((config) => {
  const token = authStore.getSnapshot().token;

  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }

  return config;
});

http.interceptors.response.use(
  (response) => response,
  (error: AxiosError) => {
    const status = error.response?.status;
    const url = error.config?.url ?? '';

    if (status === 401 && !url.includes('/platform/auth/login')) {
      authStore.clear();

      if (typeof window !== 'undefined' && window.location.pathname !== '/login') {
        window.location.assign('/login');
      }
    }

    return Promise.reject(error);
  },
);

const BAD_RESPONSE = 'The server returned an unexpected response.';

function parse<T>(schema: ZodType<T>, payload: unknown): T {
  const result = schema.safeParse(payload);

  if (!result.success) {
    throw new Error(BAD_RESPONSE);
  }

  return result.data;
}

export function apiErrorMessage(error: unknown): string {
  if (error instanceof Error && error.message === BAD_RESPONSE) {
    return error.message;
  }

  if (axios.isAxiosError(error)) {
    const data = error.response?.data as { message?: string; error?: string; errors?: Record<string, string[]> } | undefined;

    if (data?.errors) {
      const first = Object.values(data.errors).flat()[0];

      if (first) {
        return first;
      }
    }

    if (data?.message) {
      return data.message;
    }

    if (data?.error) {
      return data.error;
    }

    if (error.response?.status === 401) {
      return 'Your session expired. Log in again.';
    }

    if (!error.response) {
      return 'The API is not reachable. Check the API server and the base URL.';
    }
  }

  return error instanceof Error ? error.message : 'Request failed.';
}

export interface CompanyListFilters {
  search?: string;
  status?: string;
  plan?: string;
  page?: number;
  perPage?: number;
  sortBy?: string;
  sortDir?: 'asc' | 'desc';
}

export const platformApi = {
  auth: {
    login: (input: PlatformUserLoginInput) =>
      http.post('/platform/auth/login', input).then((response) => parse(PlatformUserLoginResponseSchema, response.data)),
    me: () =>
      http.get('/platform/auth/me').then((response) => parse(PlatformUserMeResponseSchema, response.data) as PlatformUserLoginResponse & { admin: PlatformUser }),
    logout: () => http.post('/platform/auth/logout'),
  },

  dashboard: (): Promise<PlatformDashboard> =>
    http.get('/platform/admin/dashboard').then((response) => parse(PlatformDashboardResponseSchema, response.data).data),

  companies: {
    list: (filters: CompanyListFilters): Promise<PlatformOrganizationListResponse> =>
      http
        .get('/platform/admin/companies', { params: filters })
        .then((response) => parse(PlatformOrganizationListResponseSchema, response.data)),
    get: (companyId: string): Promise<PlatformOrganizationDetail> =>
      http
        .get(`/platform/admin/companies/${companyId}`)
        .then((response) => parse(PlatformOrganizationDetailResponseSchema, response.data).data),
    create: (input: PlatformOrganizationCreateInput): Promise<PlatformOrganizationDetail> => {
      const payload = PlatformOrganizationCreateSchema.parse(input);

      return http
        .post('/platform/admin/companies', payload)
        .then((response) => parse(PlatformOrganizationDetailResponseSchema, response.data).data);
    },
    remove: (companyId: string) => http.delete(`/platform/admin/companies/${companyId}`),
    update: (companyId: string, input: PlatformOrganizationUpdateInput): Promise<PlatformOrganizationDetail> =>
      http
        .patch(`/platform/admin/companies/${companyId}`, input)
        .then((response) => parse(PlatformOrganizationDetailResponseSchema, response.data).data),
    addDomain: (companyId: string, input: { domain: string }): Promise<PlatformDomain> => {
      const payload = PlatformDomainCreateSchema.parse(input);

      return http
        .post(`/platform/admin/companies/${companyId}/domains`, payload)
        .then((response) => parse(PlatformDomainItemResponseSchema, response.data).data);
    },
    removeDomain: (companyId: string, domainId: string) =>
      http.delete(`/platform/admin/companies/${companyId}/domains/${domainId}`),
    updateModule: (companyId: string, module: string, isEnabled: boolean) =>
      http
        .patch(`/platform/admin/companies/${companyId}/modules/${module}`, { isEnabled })
        .then((response) => parse(PlatformModuleItemResponseSchema, response.data).data),
    createCompany: (companyId: string, input: PlatformCompanyCreateInput): Promise<PlatformCompany> => {
      const payload = PlatformCompanyCreateSchema.parse(input);

      return http
        .post(`/platform/admin/companies/${companyId}/companies`, payload)
        .then((response) => parse(PlatformCompanyItemResponseSchema, response.data).data);
    },
    updateCompany: (companyId: string, subCompanyId: string, input: PlatformCompanyUpdateInput): Promise<PlatformCompany> => {
      const payload = PlatformCompanyUpdateSchema.parse(input);

      return http
        .patch(`/platform/admin/companies/${companyId}/sub-companies/${subCompanyId}`, payload)
        .then((response) => parse(PlatformCompanyItemResponseSchema, response.data).data);
    },
    deleteCompany: (companyId: string, subCompanyId: string) =>
      http.delete(`/platform/admin/companies/${companyId}/sub-companies/${subCompanyId}`),
    fiscalYears: {
      create: (companyId: string, subCompanyId: string, input: PlatformFiscalYearCreateInput): Promise<PlatformFiscalYear> => {
        const payload = PlatformFiscalYearCreateSchema.parse(input);

        return http
          .post(`/platform/admin/companies/${companyId}/sub-companies/${subCompanyId}/fiscal-years`, payload)
          .then((response) => parse(PlatformFiscalYearItemResponseSchema, response.data).data);
      },
      update: (
        companyId: string,
        subCompanyId: string,
        fiscalYearId: string,
        input: PlatformFiscalYearUpdateInput,
      ): Promise<PlatformFiscalYear> => {
        const payload = PlatformFiscalYearUpdateSchema.parse(input);

        return http
          .patch(
            `/platform/admin/companies/${companyId}/sub-companies/${subCompanyId}/fiscal-years/${fiscalYearId}`,
            payload,
          )
          .then((response) => parse(PlatformFiscalYearItemResponseSchema, response.data).data);
      },
    },
    companyUsers: {
      list: (companyId: string, subCompanyId: string): Promise<PlatformCompanyUser[]> =>
        http
          .get(`/platform/admin/companies/${companyId}/sub-companies/${subCompanyId}/users`)
          .then((response) => parse(PlatformCompanyUserListResponseSchema, response.data).data),
      grant: (companyId: string, subCompanyId: string, input: PlatformCompanyUserCreateInput): Promise<PlatformCompanyUser> => {
        const payload = PlatformCompanyUserCreateSchema.parse(input);

        return http
          .post(`/platform/admin/companies/${companyId}/sub-companies/${subCompanyId}/users`, payload)
          .then((response) => parse(PlatformCompanyUserItemResponseSchema, response.data).data);
      },
      revoke: (companyId: string, subCompanyId: string, userId: string) =>
        http.delete(`/platform/admin/companies/${companyId}/sub-companies/${subCompanyId}/users/${userId}`),
    },
    companyModules: {
      list: (companyId: string, subCompanyId: string): Promise<PlatformCompanyModule[]> =>
        http
          .get(`/platform/admin/companies/${companyId}/sub-companies/${subCompanyId}/modules`)
          .then((response) => parse(PlatformCompanyModuleListResponseSchema, response.data).data),
      update: (companyId: string, subCompanyId: string, module: string, isEnabled: boolean) =>
        http
          .patch(`/platform/admin/companies/${companyId}/sub-companies/${subCompanyId}/modules/${module}`, { isEnabled })
          .then((response) => parse(PlatformCompanyModuleUpdateResponseSchema, response.data).data),
    },
  },

  admins: {
    list: (): Promise<PlatformUser[]> =>
      http.get('/platform/admin/admins').then((response) => parse(PlatformUserListResponseSchema, response.data).data),
    create: (input: PlatformUserCreateInput): Promise<PlatformUser> => {
      const payload = PlatformUserCreateSchema.parse(input);

      return http
        .post('/platform/admin/admins', payload)
        .then((response) => parse(PlatformUserItemResponseSchema, response.data).data);
    },
    update: (adminId: string, input: PlatformUserUpdateInput): Promise<PlatformUser> => {
      const payload = PlatformUserUpdateSchema.parse(input);

      return http
        .patch(`/platform/admin/admins/${adminId}`, payload)
        .then((response) => parse(PlatformUserItemResponseSchema, response.data).data);
    },
    remove: async (adminId: string) => {
      await http.delete(`/platform/admin/admins/${adminId}`);
    },
  },

  uniqueQuantityCodes: {
    list: (): Promise<PlatformUniqueQuantityCode[]> =>
      http
        .get('/unique_quantity_codes')
        .then((response) => parse(PlatformUniqueQuantityCodeListResponseSchema, response.data).data),
    get: (id: string): Promise<PlatformUniqueQuantityCode> =>
      http
        .get(`/unique_quantity_codes/${id}`)
        .then((response) => parse(PlatformUniqueQuantityCodeItemResponseSchema, response.data).data),
    create: (input: PlatformUniqueQuantityCodeCreateInput): Promise<PlatformUniqueQuantityCode> => {
      const payload = PlatformUniqueQuantityCodeCreateSchema.parse(input);

      return http
        .post('/unique_quantity_codes', payload)
        .then((response) => parse(PlatformUniqueQuantityCodeItemResponseSchema, response.data).data);
    },
    update: (id: string, input: PlatformUniqueQuantityCodeUpdateInput): Promise<PlatformUniqueQuantityCode> => {
      const payload = PlatformUniqueQuantityCodeUpdateSchema.parse(input);

      return http
        .patch(`/unique_quantity_codes/${id}`, payload)
        .then((response) => parse(PlatformUniqueQuantityCodeItemResponseSchema, response.data).data);
    },
    remove: async (id: string) => {
      await http.delete(`/unique_quantity_codes/${id}`);
    },
  },
};

export type { PlatformOrganizationListResponse };
