import {  createRootRouteWithContext } from '@tanstack/react-router'
import { RootLayout } from '@/features/layout/root-layout'
import { QueryClient } from '@tanstack/react-query'
import NotFoundError from '@/features/errors/not-found-error'
import GeneralError from '@/features/errors/general-error'

export interface MyRouterContext {
  queryClient: QueryClient
}

export const Route = createRootRouteWithContext<MyRouterContext>()(({
  component: RootLayout,
  notFoundComponent: () => <NotFoundError />,
  errorComponent: () => <GeneralError />,
})
)