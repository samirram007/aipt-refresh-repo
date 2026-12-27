import { queryOptions } from '@tanstack/react-query';
import { API } from '@aipt/shared';

export interface DocumentListParams {
  search?: string;
  documentType?: string;
  documentStatus?: string;
  page?: number;
  perPage?: number;
  sortBy?: string;
  sortDir?: 'asc' | 'desc';
}

function hasToken(): boolean {
  return typeof localStorage !== 'undefined' && !!localStorage.getItem('token');
}

export const documentsQueryOptions = (params: DocumentListParams = {}) =>
  queryOptions({
    queryKey: ['documents', params],
    queryFn: () => API.documents.list(params),
    enabled: hasToken(),
  });

export const documentQueryOptions = (id: string) =>
  queryOptions({
    queryKey: ['documents', 'detail', id],
    queryFn: () => API.documents.get(id),
    enabled: !!id && hasToken(),
  });

export const documentMetaQueryOptions = () =>
  queryOptions({
    queryKey: ['documents', 'meta'],
    queryFn: () => API.documents.meta(),
    enabled: hasToken(),
  });

export const documentSharesQueryOptions = (id: string) =>
  queryOptions({
    queryKey: ['documents', 'detail', id, 'shares'],
    queryFn: () => API.documents.shares.list(id),
    enabled: !!id && hasToken(),
  });
