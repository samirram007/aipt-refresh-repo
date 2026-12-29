import { createFileRoute } from '@tanstack/react-router'
import { GuestLayout } from '@/features/layout/guest-layout'

export const Route = createFileRoute('/_guest')({
  component: GuestLayout,
})
