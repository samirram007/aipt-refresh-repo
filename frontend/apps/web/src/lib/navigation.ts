export interface NavItem {
  label: string
  to: string
}

export interface NavGroup {
  title: string
  to: string
  items: NavItem[]
}

export const NAV_GROUPS: NavGroup[] = [
  {
    title: 'ERP',
    to: '/erp',
    items: [
      { label: 'ERP Overview', to: '/erp' },
      { label: 'Stock Items', to: '/erp/items' },
      { label: 'Parties', to: '/erp/parties' },
      { label: 'Vouchers', to: '/erp/vouchers' },
      { label: 'Base Modules', to: '/erp/base' },
    ],
  },
  {
    title: 'Documents',
    to: '/documents',
    items: [{ label: 'Documents', to: '/documents' }],
  },
  {
    title: 'Administration',
    to: '/settings',
    items: [{ label: 'Settings', to: '/settings' }],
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
