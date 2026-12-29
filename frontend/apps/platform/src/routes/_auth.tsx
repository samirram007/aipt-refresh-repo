import { createFileRoute } from '@tanstack/react-router'
import { TenantAuthGuard } from '@/features/auth/auth-guard'
import { AuthLayout } from '@/features/layout/auth-layout'

function AuthLayoutRoute() {
  return (
    <TenantAuthGuard>
      <AuthLayout />
    </TenantAuthGuard>
  )
}

export const Route = createFileRoute('/_auth')({
  component: AuthLayoutRoute,
})
