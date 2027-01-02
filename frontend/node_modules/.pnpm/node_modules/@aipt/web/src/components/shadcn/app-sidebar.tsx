import { useEffect, useState } from 'react'
import { Link, useRouterState } from '@tanstack/react-router'
import {
  ChevronRightIcon,
  GalleryVerticalEndIcon,
  LogOutIcon,
} from '@aipt/shared/ui/icons'

import {
  Collapsible,
  CollapsibleContent,
  CollapsibleTrigger,
} from '@/components/shadcn/ui/collapsible'
import {
  Sidebar,
  SidebarContent,
  SidebarFooter,
  SidebarGroup,
  SidebarHeader,
  SidebarMenu,
  SidebarMenuButton,
  SidebarMenuItem,
  SidebarMenuSub,
  SidebarMenuSubButton,
  SidebarMenuSubItem,
  SidebarRail,
} from '@/components/shadcn/ui/sidebar'
import { resolveAssetUrl } from '@aipt/shared'
import { useAuth } from '@/lib/authProvider'
import { isNavItemActive, NAV_GROUPS } from '@/lib/navigation'

function initials(name?: string | null) {
  const parts = (name ?? '').trim().split(/\s+/).filter(Boolean)
  if (parts.length === 0) return 'U'
  return parts
    .slice(0, 2)
    .map((part) => part[0]?.toUpperCase() ?? '')
    .join('')
}

export function AppSidebar({ ...props }: React.ComponentProps<typeof Sidebar>) {
  const pathname = useRouterState({ select: (state) => state.location.pathname })
  const { tenant, user, logout } = useAuth()
  const avatarUrl = resolveAssetUrl(user?.avatarUrl)

  const activeGroup = NAV_GROUPS.find((group) =>
    group.items.some((item) => isNavItemActive(pathname, item.to)),
  )?.title

  const [openGroups, setOpenGroups] = useState<Record<string, boolean>>(() => ({
    [activeGroup ?? 'ERP']: true,
  }))

  useEffect(() => {
    if (!activeGroup) return
    setOpenGroups((current) =>
      current[activeGroup] ? current : { ...current, [activeGroup]: true },
    )
  }, [activeGroup])

  return (
    <Sidebar {...props}>
      <SidebarHeader>
        <SidebarMenu>
          <SidebarMenuItem>
            <SidebarMenuButton size="lg" render={<Link to="/erp" />}>
              <div className="flex aspect-square size-8 items-center justify-center rounded-lg bg-sidebar-primary text-sidebar-primary-foreground">
                <GalleryVerticalEndIcon className="size-4" />
              </div>
              <div className="flex min-w-0 flex-col gap-0.5 leading-none">
                <span className="font-medium">AIPT ERP</span>
                <span className="truncate text-xs text-sidebar-foreground/70">
                  {tenant?.name || tenant?.slug || 'Admin Console'}
                </span>
              </div>
            </SidebarMenuButton>
          </SidebarMenuItem>
        </SidebarMenu>
      </SidebarHeader>
      <SidebarContent>
        {NAV_GROUPS.map((group) => (
          <SidebarGroup key={group.title}>
            <SidebarMenu>
              <Collapsible
                open={openGroups[group.title] ?? false}
                onOpenChange={(open) =>
                  setOpenGroups((current) => ({ ...current, [group.title]: open }))
                }
                className="group/collapsible"
              >
                <SidebarMenuItem>
                  <SidebarMenuButton render={<CollapsibleTrigger />}>
                    {group.title}
                    <ChevronRightIcon className="ml-auto transition-transform group-aria-expanded/menu-button:rotate-90" />
                  </SidebarMenuButton>
                  {group.items.length ? (
                    <CollapsibleContent>
                      <SidebarMenuSub>
                        {group.items.map((item) => (
                          <SidebarMenuSubItem key={item.to}>
                            <SidebarMenuSubButton
                              isActive={isNavItemActive(pathname, item.to)}
                              render={<Link to={item.to} />}
                            >
                              {item.label}
                            </SidebarMenuSubButton>
                          </SidebarMenuSubItem>
                        ))}
                      </SidebarMenuSub>
                    </CollapsibleContent>
                  ) : null}
                </SidebarMenuItem>
              </Collapsible>
            </SidebarMenu>
          </SidebarGroup>
        ))}
      </SidebarContent>
      <SidebarFooter className="border-t border-sidebar-border">
        <div className="flex items-center gap-2 px-1 py-0.5">
          <div className="flex size-8 shrink-0 items-center justify-center overflow-hidden rounded-full bg-sidebar-accent text-xs font-semibold text-sidebar-accent-foreground">
            {avatarUrl ? (
              <img src={avatarUrl} alt={user?.name ?? 'Profile image'} className="size-8 object-cover" />
            ) : (
              initials(user?.name)
            )}
          </div>
          <div className="min-w-0 flex-1">
            <p className="truncate text-sm font-medium text-sidebar-foreground">
              {user?.name ?? 'User'}
            </p>
            <p className="truncate text-xs text-sidebar-foreground/60">
              {user?.email ?? user?.role ?? ''}
            </p>
          </div>
          <button
            type="button"
            onClick={logout}
            title="Logout"
            aria-label="Logout"
            className="rounded-md p-1.5 text-sidebar-foreground/60 transition-colors hover:bg-sidebar-accent hover:text-sidebar-foreground"
          >
            <LogOutIcon className="size-4" />
          </button>
        </div>
      </SidebarFooter>
      <SidebarRail />
    </Sidebar>
  )
}
