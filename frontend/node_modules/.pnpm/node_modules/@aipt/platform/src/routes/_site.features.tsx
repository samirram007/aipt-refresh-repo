import { createFileRoute } from '@tanstack/react-router'
import { FeaturesPage } from '@/features/home/pages/features-page'

export const Route = createFileRoute('/_site/features')({
  component: FeaturesPage,
})
