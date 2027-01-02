export interface NavItem {
  label: string
  to: string
}

export interface NavGroup {
  title: string
  to: string
  items: NavItem[]
}

export const ERP_NAV_GROUPS: NavGroup[] = [
  {
    title: 'Overview',
    to: '/erp',
    items: [{ label: 'ERP Overview', to: '/erp' }],
  },
  {
    title: 'Masters',
    to: '/erp/items',
    items: [
      { label: 'Stock Items', to: '/erp/items' },
      { label: 'Parties', to: '/erp/parties' },
      { label: 'Base Modules', to: '/erp/base' },
    ],
  },
  {
    title: 'Transactions',
    to: '/erp/vouchers',
    items: [
      { label: 'Vouchers', to: '/erp/vouchers' },
      { label: 'Delivery Notes', to: '/erp/delivery-notes' },
      { label: 'Receipt Notes', to: '/erp/receipt-notes' },
      { label: 'Opening Stock', to: '/erp/opening-stock' },
      { label: 'Conversion Journal', to: '/erp/conversion-journal' },
      { label: 'Stock Movement', to: '/erp/stock-movement' },
    ],
  },
  {
    title: 'Payroll & Tax',
    to: '/erp/payroll',
    items: [
      { label: 'Payroll', to: '/erp/payroll' },
      { label: 'Taxation', to: '/erp/taxation' },
    ],
  },
  {
    title: 'Inventory & Pricing',
    to: '/erp/batches',
    items: [{ label: 'Batches & Pricing', to: '/erp/batches' }],
  },
]

export const NAV_GROUPS: NavGroup[] = [
  ...ERP_NAV_GROUPS,
  {
    title: 'Documents',
    to: '/documents',
    items: [{ label: 'Documents', to: '/documents' }],
  },
  {
    title: 'Administration',
    to: '/settings',
    items: [
      { label: 'Settings', to: '/settings' },
      { label: 'Database Backup', to: '/backups' },
      { label: 'Help Center', to: '/help' },
      { label: 'FAQs', to: '/faqs' },
      { label: 'Support Tickets', to: '/support' },
    ],
  },
]

const EXACT_NAV_PATHS = new Set(['/erp'])

export function isNavItemActive(pathname: string, to: string): boolean {
  if (to === '/' || EXACT_NAV_PATHS.has(to)) return pathname === to
  return pathname === to || pathname.startsWith(`${to}/`)
}

export function findCurrentNavItem(pathname: string) {
  for (const group of NAV_GROUPS) {
    const item = group.items.find((entry) => isNavItemActive(pathname, entry.to))
    if (item) return { group, item }
  }
  return null
}
