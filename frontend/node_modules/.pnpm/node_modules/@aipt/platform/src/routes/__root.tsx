import {  createRootRouteWithContext } from '@tanstack/react-router'
import { RootLayout } from '@/features/layout/root-layout'
import { QueryClient } from '@tanstack/react-query'
import NotFoundError from '@/features/errors/not-found-error'
import GeneralError from '@/features/errors/general-error'
import { AuthContextValue } from '@/features/auth/auth-context'

export interface MyRouterContext {
  queryClient: QueryClient
  auth: AuthContextValue
}

export const Route = createRootRouteWithContext<MyRouterContext>()(({
  component: RootLayout,
  notFoundComponent: () => <NotFoundError />,
  errorComponent: () => <GeneralError />,
})
)