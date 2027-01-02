import { queryOptions } from '@tanstack/react-query';
import { erpApi } from './client';

export type StockDocumentKind = 'delivery_note' | 'receipt_note' | 'opening_stock' | 'conversion_journal' | 'stock_movement';

export interface StockDocumentConfig {
  kind: StockDocumentKind;
  title: string;
  description: string;
  voucherCode?: string;
  module?: string;
  fixedDirection?: 'in' | 'out';
  allowMixedDirection?: boolean;
}

export const STOCK_DOCUMENT_CONFIGS: Record<StockDocumentKind, StockDocumentConfig> = {
  delivery_note: {
    kind: 'delivery_note',
    title: 'Delivery Notes',
    description: 'Dispatch goods out of stock. Creates outward stock movements.',
    voucherCode: 'DLNT',
    module: 'delivery_note',
    fixedDirection: 'out',
  },
  receipt_note: {
    kind: 'receipt_note',
    title: 'Receipt Notes',
    description: 'Receive goods into stock without a purchase invoice. Creates inward stock movements.',
    voucherCode: 'RCNT',
    module: 'receipt_note',
    fixedDirection: 'in',
  },
  opening_stock: {
    kind: 'opening_stock',
    title: 'Opening Stock',
    description: 'Opening balances at the start of the fiscal year. Only one opening stock voucher is allowed per fiscal year.',
    voucherCode: 'OPNSK',
    module: 'opening_stock',
    fixedDirection: 'in',
  },
  conversion_journal: {
    kind: 'conversion_journal',
    title: 'Conversion Journal',
    description: 'Convert stock items between forms. Each voucher needs inward and outward entries.',
    voucherCode: 'CONV',
    module: 'conversion_journal',
    allowMixedDirection: true,
  },
  stock_movement: {
    kind: 'stock_movement',
    title: 'Stock Movement',
    description: 'Every inward and outward stock movement from stock documents.',
  },
};

function hasToken(): boolean {
  return typeof localStorage !== 'undefined' && !!localStorage.getItem('token');
}

export const voucherTypesQueryOptions = () =>
  queryOptions({
    queryKey: ['erp', 'voucher-types-list'],
    queryFn: () => erpApi.baseModules.list('voucher_types'),
    enabled: hasToken(),
    staleTime: 1000 * 60 * 5,
  });

export const stockItemOptionsQueryOptions = () =>
  queryOptions({
    queryKey: ['erp', 'stock-item-options'],
    queryFn: () => erpApi.baseModules.options('stock_items'),
    enabled: hasToken(),
    staleTime: 1000 * 60 * 5,
  });

export const storageUnitOptionsQueryOptions = () =>
  queryOptions({
    queryKey: ['erp', 'storage-unit-options'],
    queryFn: () => erpApi.baseModules.options('storage_units'),
    enabled: hasToken(),
    staleTime: 1000 * 60 * 5,
  });

export const stockVoucherListQueryOptions = (voucherTypeId?: string) =>
  queryOptions({
    queryKey: ['erp', 'stock-vouchers', voucherTypeId ?? 'all'],
    queryFn: () => erpApi.vouchers.list(voucherTypeId ? { voucherTypeId } : undefined),
    enabled: hasToken(),
  });

export const stockVoucherDetailQueryOptions = (id: string) =>
  queryOptions({
    queryKey: ['erp', 'stock-voucher', id],
    queryFn: () => erpApi.vouchers.get(id),
    enabled: hasToken() && !!id,
  });

export const openingStockStatusQueryOptions = () =>
  queryOptions({
    queryKey: ['erp', 'opening-stock-status'],
    queryFn: () => erpApi.vouchers.openingStockStatus(),
    enabled: hasToken(),
  });

export const stockMovementsQueryOptions = (params: Record<string, string | number | undefined>) =>
  queryOptions({
    queryKey: ['erp', 'stock-movements', params],
    queryFn: () => erpApi.vouchers.stockMovements(params),
    enabled: hasToken(),
  });
