import { queryOptions } from '@tanstack/react-query';
import { getBaseModule } from '@aipt/erp';
import { erpApi } from './client';

function hasToken(): boolean {
  return typeof localStorage !== 'undefined' && !!localStorage.getItem('token');
}

export const baseModuleListQueryOptions = (moduleKey: string) =>
  queryOptions({
    queryKey: ['erp', 'base-modules', moduleKey],
    queryFn: () => erpApi.baseModules.list(moduleKey),
    enabled: hasToken() && !!getBaseModule(moduleKey),
  });

export const baseModuleOptionsQueryOptions = (endpoint: string) =>
  queryOptions({
    queryKey: ['erp', 'base-module-options', endpoint],
    queryFn: () => erpApi.baseModules.options(endpoint),
    enabled: hasToken() && endpoint !== '',
    staleTime: 1000 * 60 * 5,
  });
