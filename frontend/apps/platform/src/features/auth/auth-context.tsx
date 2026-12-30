import { createContext, useCallback, useContext, useEffect, useMemo, useState } from 'react'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { API } from '@aipt/shared'
import { tenantSchema, type LoginValues, type RegisterValues, type Tenant } from '@/features/auth/auth-schema'
import {
  tenantCompaniesQueryKey,
  tenantCompaniesQueryOptions,
  tenantModulesQueryKey,
} from '@/features/companies/company-queries'

const TOKEN_KEY = 'token'
const TENANT_KEY = 'tenant'

export interface AuthContextValue {
  token: string | null
  tenant: Tenant | null
  isAuthenticated: boolean
  isAuthLoading: boolean
  isLoggingIn: boolean
  isRegistering: boolean
  login: (values: LoginValues) => Promise<void>
  register: (values: RegisterValues) => Promise<void>
  logout: () => Promise<void>
}

export type AuthContextType = AuthContextValue

export const AuthContext = createContext<AuthContextValue | null>(null)

export function useAuth() {
  const ctx = useContext(AuthContext)
  if (!ctx) throw new Error('useAuth must be used within AuthProvider')
  return ctx
}

function readStoredToken(): string | null {
  if (typeof localStorage === 'undefined') return null
  return localStorage.getItem(TOKEN_KEY)
}

function readStoredTenant(): Tenant | null {
  if (typeof localStorage === 'undefined') return null
  const raw = localStorage.getItem(TENANT_KEY)
  if (!raw) return null
  try {
    const parsed = tenantSchema.safeParse(JSON.parse(raw))
    return parsed.success ? parsed.data : null
  } catch {
    return null
  }
}

export function AuthProvider({ children }: { children: React.ReactNode }) {
  const queryClient = useQueryClient()
  const [token, setToken] = useState<string | null>(() => readStoredToken())
  const [tenant, setTenant] = useState<Tenant | null>(() => readStoredTenant())

  const clearAuth = useCallback(() => {
    if (typeof localStorage !== 'undefined') {
      localStorage.removeItem(TOKEN_KEY)
      localStorage.removeItem(TENANT_KEY)
    }
    setToken(null)
    setTenant(null)
    queryClient.removeQueries({ queryKey: tenantCompaniesQueryKey })
    queryClient.removeQueries({ queryKey: tenantModulesQueryKey })
  }, [queryClient])

  const storeSession = useCallback((nextToken: string, rawTenant: unknown) => {
    localStorage.setItem(TOKEN_KEY, nextToken)
    setToken(nextToken)

    const parsed = tenantSchema.safeParse(rawTenant)
    if (parsed.success) {
      localStorage.setItem(TENANT_KEY, JSON.stringify(parsed.data))
      setTenant(parsed.data)
    } else {
      localStorage.removeItem(TENANT_KEY)
      setTenant(null)
    }
  }, [])

  // Load the current session user and tenant. This also validates a stored token.
  const meQuery = useQuery({
    queryKey: ['tenant-auth', 'me'],
    queryFn: API.auth.me,
    enabled: !!token,
    retry: 1,
  })

  useEffect(() => {
    if (!meQuery.data?.tenant) return
    const parsed = tenantSchema.safeParse(meQuery.data.tenant)
    if (parsed.success) {
      localStorage.setItem(TENANT_KEY, JSON.stringify(parsed.data))
      setTenant(parsed.data)
    }
  }, [meQuery.data])

  useEffect(() => {
    if (meQuery.isError) clearAuth()
  }, [meQuery.isError, clearAuth])

  const loginMutation = useMutation({
    mutationFn: (values: LoginValues) => API.tenant.auth.login(values),
    onSuccess: async (data) => {
      console.log('loginMutation onSuccess data', data)
     
      const nextToken = data.token ?? data.accessToken ?? ''
      if (!nextToken) {
        throw new Error('Login failed: the server did not return a token.')
      }
      storeSession(nextToken, data.tenant)
      // On successful tenant login, fetch the companies under this tenant.
      try {
        await queryClient.fetchQuery(tenantCompaniesQueryOptions())
      } catch {
        // The dashboard can load the list again later.
      }
    },
  })

  const registerMutation = useMutation({
    mutationFn: (values: RegisterValues) => API.auth.register(values),
    onSuccess: async (data) => {
      const nextToken = data.token ?? data.accessToken ?? ''
      if (!nextToken) {
        throw new Error('Registration failed: the server did not return a token.')
      }
      storeSession(nextToken, data.tenant)
      try {
        await queryClient.fetchQuery(tenantCompaniesQueryOptions())
      } catch {
        // The dashboard can load the list again later.
      }
    },
  })

  const logoutMutation = useMutation({
    mutationFn: () => API.auth.logout(),
    onSettled: () => {
      clearAuth()
      queryClient.removeQueries({ queryKey: ['tenant-auth'] })
    },
  })

  const login = useCallback(
    async (values: LoginValues) => {
      await loginMutation.mutateAsync(values)
    },
    [loginMutation]
  )

  const register = useCallback(
    async (values: RegisterValues) => {
      await registerMutation.mutateAsync(values)
    },
    [registerMutation]
  )

  const logout = useCallback(async () => {
    await logoutMutation.mutateAsync()
  }, [logoutMutation])

  const isAuthLoading = !!token && meQuery.isPending

  const value = useMemo<AuthContextValue>(
    () => ({
      token,
      tenant,
      isAuthenticated: !!token,
      isAuthLoading,
      isLoggingIn: loginMutation.isPending,
      isRegistering: registerMutation.isPending,
      login,
      register,
      logout,
    }),
    [token, tenant, isAuthLoading, loginMutation.isPending, registerMutation.isPending, login, register, logout]
  )

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>
}
