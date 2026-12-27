import { queryOptions } from '@tanstack/react-query';
import { platformApi, type CompanyListFilters } from '../../lib/api';

export const platformKeys = {
  all: ['platform'] as const,
  dashboard: () => [...platformKeys.all, 'dashboard'] as const,
  companies: (filters: CompanyListFilters) => [...platformKeys.all, 'companies', filters] as const,
  company: (companyId: string) => [...platformKeys.all, 'company', companyId] as const,
  companyUsers: (companyId: string, subCompanyId: string) =>
    [...platformKeys.all, 'company-users', companyId, subCompanyId] as const,
  companyModules: (companyId: string, subCompanyId: string) =>
    [...platformKeys.all, 'company-modules', companyId, subCompanyId] as const,
  admins: () => [...platformKeys.all, 'admins'] as const,
};

export const dashboardQueryOptions = () =>
  queryOptions({
    queryKey: platformKeys.dashboard(),
    queryFn: () => platformApi.dashboard(),
  });

export const companyListQueryOptions = (filters: CompanyListFilters) =>
  queryOptions({
    queryKey: platformKeys.companies(filters),
    queryFn: () => platformApi.companies.list(filters),
  });

export const companyDetailQueryOptions = (companyId: string) =>
  queryOptions({
    queryKey: platformKeys.company(companyId),
    queryFn: () => platformApi.companies.get(companyId),
  });

export const companyUsersQueryOptions = (companyId: string, subCompanyId: string) =>
  queryOptions({
    queryKey: platformKeys.companyUsers(companyId, subCompanyId),
    queryFn: () => platformApi.companies.companyUsers.list(companyId, subCompanyId),
  });

export const companyModulesQueryOptions = (companyId: string, subCompanyId: string) =>
  queryOptions({
    queryKey: platformKeys.companyModules(companyId, subCompanyId),
    queryFn: () => platformApi.companies.companyModules.list(companyId, subCompanyId),
  });

export const adminsQueryOptions = () =>
  queryOptions({
    queryKey: platformKeys.admins(),
    queryFn: () => platformApi.admins.list(),
  });

export const uniqueQuantityCodesQueryOptions = () =>
  queryOptions({
    queryKey: [...platformKeys.all, 'unique-quantity-codes'] as const,
    queryFn: () => platformApi.uniqueQuantityCodes.list(),
  });
