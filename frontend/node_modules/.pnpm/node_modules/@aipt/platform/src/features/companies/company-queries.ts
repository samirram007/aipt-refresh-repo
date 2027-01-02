import { queryOptions, useQuery } from '@tanstack/react-query'
import { API } from '@aipt/shared'
import { z } from 'zod'
import {
  companyListSchema,
  companyModuleListSchema,
  currencySchema,
  domainSchema,
  moduleListSchema,
} from '@/features/auth/auth-schema'

export const tenantCompaniesQueryKey = ['tenant', 'companies'] as const
export const tenantModulesQueryKey = ['tenant', 'modules'] as const
export const currenciesQueryKey = ['currencies'] as const

/**
 * GET /api/v1/tenant/companies
 * Returns the companies under the signed-in tenant.
 */
export function tenantCompaniesQueryOptions() {
  return queryOptions({
    queryKey: tenantCompaniesQueryKey,
    queryFn: async () => {
      const response = await API.tenant.companies.list()
      const parsed = companyListSchema.safeParse(response?.data ?? [])
      return parsed.success ? parsed.data : []
    },
  })
}

export function useTenantCompanies(enabled = true) {
  return useQuery({
    ...tenantCompaniesQueryOptions(),
    enabled,
  })
}

/**
 * GET /api/v1/tenant/companies/{company}/domains
 * Returns the domain of one company.
 */
export function companyDomainsQueryKey(companyId: string) {
  return ['tenant', 'companies', companyId, 'domains'] as const
}

export function companyDomainsQueryOptions(companyId: string) {
  return queryOptions({
    queryKey: companyDomainsQueryKey(companyId),
    queryFn: async () => {
      const response = await API.tenant.companies.domains.list(companyId)
      const parsed = z.array(domainSchema).safeParse(response?.data ?? [])
      return parsed.success ? parsed.data : []
    },
  })
}

export function useCompanyDomains(companyId: string | null, enabled = true) {
  return useQuery({
    ...companyDomainsQueryOptions(companyId ?? ''),
    enabled: enabled && !!companyId,
  })
}

/**
 * GET /api/v1/tenant/companies/{company}/modules
 * Returns the modules that can be enabled or disabled for one company.
 */
export function companyModulesQueryKey(companyId: string) {
  return ['tenant', 'companies', companyId, 'modules'] as const
}

export function companyModulesQueryOptions(companyId: string) {
  return queryOptions({
    queryKey: companyModulesQueryKey(companyId),
    queryFn: async () => {
      const response = await API.tenant.companies.modules.list(companyId)
      const parsed = companyModuleListSchema.safeParse(response?.data ?? [])
      return parsed.success ? parsed.data : []
    },
  })
}

export function useCompanyModules(companyId: string | null, enabled = true) {
  return useQuery({
    ...companyModulesQueryOptions(companyId ?? ''),
    enabled: enabled && !!companyId,
  })
}

/**
 * GET /api/v1/tenant/modules
 * Returns the modules that the tenant can enable or disable.
 */
export function tenantModulesQueryOptions() {
  return queryOptions({
    queryKey: tenantModulesQueryKey,
    queryFn: async () => {
      const response = await API.tenant.modules.list()
      const parsed = moduleListSchema.safeParse(response?.data ?? [])
      return parsed.success ? parsed.data : []
    },
  })
}

export function useTenantModules(enabled = true) {
  return useQuery({
    ...tenantModulesQueryOptions(),
    enabled,
  })
}

/**
 * GET /api/v1/currencies
 */
export function currenciesQueryOptions() {
  return queryOptions({
    queryKey: currenciesQueryKey,
    queryFn: async () => {
      const response = await API.currencies.list()
      const raw = Array.isArray(response) ? response : (response?.data ?? [])
      const parsed = z.array(currencySchema).safeParse(raw)
      if (!parsed.success) {
        console.error('currencies parse failed', parsed.error, raw)
      }
      return parsed.success ? parsed.data : (Array.isArray(raw) ? raw : [])
    },
  })
}

export function useCurrencies(enabled = true) {
  return useQuery({
    ...currenciesQueryOptions(),
    enabled,
  })
}
