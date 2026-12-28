import { useEffect } from 'react'
import { useNavigate } from '@tanstack/react-router'
import { toast } from '@aipt/shared'
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuSeparator,
  DropdownMenuShortcut,
  DropdownMenuTrigger,
} from '@/components/shadcn/ui/dropdown-menu'
import { useAuth } from '@/lib/authProvider'

function initials(name?: string | null) {
  const parts = (name ?? '').trim().split(/\s+/).filter(Boolean)
  if (parts.length === 0) return 'U'
  return parts
    .slice(0, 2)
    .map((part) => part[0]?.toUpperCase() ?? '')
    .join('')
}

export function ProfileMenu() {
  const { user, logout } = useAuth()
  const navigate = useNavigate()

  const unavailable = (title: string) => {
    toast.info(title, 'This option is not available yet.')
  }

  useEffect(() => {
    const onKeyDown = (event: KeyboardEvent) => {
      const mod = event.metaKey || event.ctrlKey
      if (!mod) return
      const key = event.key.toLowerCase()

      if (event.shiftKey && key === 'p') {
        event.preventDefault()
        navigate({ to: '/settings' })
      }
      if (event.shiftKey && key === 'b') {
        event.preventDefault()
        toast.info('Change background', 'This option is not available yet.')
      }
      if (event.shiftKey && key === 'd') {
        event.preventDefault()
        toast.info('Change password', 'This option is not available yet.')
      }
      if (!event.shiftKey && key === 's') {
        event.preventDefault()
        navigate({ to: '/settings' })
      }
      if (event.shiftKey && key === 'q') {
        event.preventDefault()
        logout()
      }
    }

    window.addEventListener('keydown', onKeyDown)
    return () => window.removeEventListener('keydown', onKeyDown)
  }, [logout, navigate])

  return (
    <DropdownMenu>
      <DropdownMenuTrigger
        className="flex size-8 shrink-0 items-center justify-center rounded-full bg-primary text-xs font-semibold text-primary-foreground outline-none transition-colors hover:bg-primary/80 focus-visible:ring-2 focus-visible:ring-ring"
        aria-label="Open profile menu"
      >
        {initials(user?.name)}
      </DropdownMenuTrigger>
      <DropdownMenuContent
        align="end"
        sideOffset={8}
        className="w-64 border border-border bg-popover p-1.5 shadow-xl"
      >
        <div className="px-2.5 py-2">
          <p className="truncate text-sm font-semibold text-foreground">
            {user?.name ?? 'Admin User'}
          </p>
          <p className="truncate text-xs text-muted-foreground">
            {user?.email ?? 'No email'}
          </p>
        </div>
        <DropdownMenuSeparator />
        <DropdownMenuItem
          className="px-2.5 py-2"
          onClick={() => navigate({ to: '/settings' })}
        >
          Profile
          <DropdownMenuShortcut>⇧⌘P</DropdownMenuShortcut>
        </DropdownMenuItem>
        <DropdownMenuItem
          className="px-2.5 py-2"
          onClick={() => unavailable('Change background')}
        >
          Change Background
          <DropdownMenuShortcut>⇧⌘B</DropdownMenuShortcut>
        </DropdownMenuItem>
        <DropdownMenuItem
          className="px-2.5 py-2"
          onClick={() => unavailable('Change password')}
        >
          Change Password
          <DropdownMenuShortcut>⇧⌘D</DropdownMenuShortcut>
        </DropdownMenuItem>
        <DropdownMenuItem className="px-2.5 py-2" onClick={() => unavailable('FAQs')}>
          FAQs
        </DropdownMenuItem>
        <DropdownMenuItem
          className="px-2.5 py-2"
          onClick={() => navigate({ to: '/documents' })}
        >
          Documents
        </DropdownMenuItem>
        <DropdownMenuItem
          className="px-2.5 py-2"
          onClick={() => unavailable('Support tickets')}
        >
          Support Tickets
        </DropdownMenuItem>
        <DropdownMenuItem
          className="px-2.5 py-2"
          onClick={() => unavailable('Help center')}
        >
          Help Center
        </DropdownMenuItem>
        <DropdownMenuSeparator />
        <DropdownMenuItem
          className="px-2.5 py-2"
          onClick={() => navigate({ to: '/settings' })}
        >
          Settings
          <DropdownMenuShortcut>⌘S</DropdownMenuShortcut>
        </DropdownMenuItem>
        <DropdownMenuSeparator />
        <DropdownMenuItem className="px-2.5 py-2" onClick={logout}>
          Log out
          <DropdownMenuShortcut>⇧⌘Q</DropdownMenuShortcut>
        </DropdownMenuItem>
      </DropdownMenuContent>
    </DropdownMenu>
  )
}
