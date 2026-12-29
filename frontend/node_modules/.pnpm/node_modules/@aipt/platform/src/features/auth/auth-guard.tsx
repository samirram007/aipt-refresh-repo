import { useEffect } from 'react'
import { useNavigate } from '@tanstack/react-router'
import { useAuth } from '@/features/auth/auth-context'

/**
 * Protects tenant pages. It waits for the stored session check and sends
 * unauthenticated users to the login page.
 */
export function TenantAuthGuard({ children }: { children: React.ReactNode }) {
  const { isAuthenticated, isAuthLoading } = useAuth()
  const navigate = useNavigate()

  useEffect(() => {
    if (!isAuthLoading && !isAuthenticated) {
      navigate({ to: '/login', replace: true })
    }
  }, [isAuthLoading, isAuthenticated, navigate])

  if (isAuthLoading) {
    return <div className="p-8 text-sm text-muted-foreground">Checking your session…</div>
  }

  if (!isAuthenticated) {
    return null
  }

  return <>{children}</>
}
