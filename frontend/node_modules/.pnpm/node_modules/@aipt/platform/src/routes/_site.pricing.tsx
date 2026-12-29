import { createFileRoute } from '@tanstack/react-router'
import { PricingPage } from '@/features/home/pages/pricing-page'

export const Route = createFileRoute('/_site/pricing')({
  component: PricingPage,
})
