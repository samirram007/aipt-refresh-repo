import { useMutation, useQuery, queryOptions } from '@tanstack/react-query';
import { API } from '@aipt/shared';

function hasToken(): boolean {
  return typeof localStorage !== 'undefined' && !!localStorage.getItem('token');
}

export const authQueryOptions = () =>
  queryOptions({
    queryKey: ['auth', 'me'],
    queryFn: () => API.auth.me(),
    enabled: hasToken(),
  });

export const useLoginMutation = () =>
  useMutation({
    mutationFn: (input: { email: string; password: string }) => API.auth.login(input),
  });

export const useLogoutMutation = () =>
  useMutation({
    mutationFn: () => API.auth.logout(),
  });

export const useAuthMe = () => useQuery(authQueryOptions());
