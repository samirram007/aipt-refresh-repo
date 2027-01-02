import { useContext } from 'react'
import {
  AuthContext,
  type AuthContextValue,
} from '@/features/auth/auth-context'

const fallback: AuthContextValue = {
  token: null,
  tenant: null,
  isAuthenticated: false,
  isAuthLoading: false,
  isLoggingIn: false,
  isRegistering: false,
  login: async () => {},
  register: async () => {},
  logout: async () => {},
}

/**
 * Safe wrapper around useAuth that returns fallback values instead of throwing
 * when rendered outside AuthProvider (e.g., during error boundary catches).
 */
export function useAuthSafe(): AuthContextValue {
  const context = useContext(AuthContext)
  return context ?? fallback
}
