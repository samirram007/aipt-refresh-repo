import { createFileRoute } from '@tanstack/react-router'
import { MarketingLayout } from '@/features/layout/marketing-layout'

export const Route = createFileRoute('/_site')({
  component: MarketingLayout,
})
