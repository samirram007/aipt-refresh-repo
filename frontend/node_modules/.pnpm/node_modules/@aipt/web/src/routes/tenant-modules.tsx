import { createFileRoute, redirect } from '@tanstack/react-router'

export const Route = createFileRoute('/tenant-modules')({
  beforeLoad: () => {
    throw redirect({ to: '/erp/base' })
  },
})
