import { useEffect, useState } from 'react'
import { useNavigate } from '@tanstack/react-router'
import { API, Modal, resolveAssetUrl, toast } from '@aipt/shared'
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuSeparator,
  DropdownMenuShortcut,
  DropdownMenuTrigger,
} from '@/components/shadcn/ui/dropdown-menu'
import { ChangeBackgroundModal } from '@/components/ChangeBackgroundModal'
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
  const [passwordOpen, setPasswordOpen] = useState(false)
  const [backgroundOpen, setBackgroundOpen] = useState(false)
  const [currentPassword, setCurrentPassword] = useState('')
  const [newPassword, setNewPassword] = useState('')
  const [confirmPassword, setConfirmPassword] = useState('')
  const [saving, setSaving] = useState(false)
  const [error, setError] = useState('')

  const openPasswordModal = () => {
    setError('')
    setPasswordOpen(true)
  }

  async function handleChangePassword(event: React.FormEvent) {
    event.preventDefault()
    if (newPassword !== confirmPassword) {
      setError('Passwords do not match.')
      return
    }
    setError('')
    setSaving(true)
    try {
      await API.auth.changePassword({
        current_password: currentPassword,
        new_password: newPassword,
        new_password_confirmation: confirmPassword,
      })
      toast.success('Password changed successfully.')
      setPasswordOpen(false)
      setCurrentPassword('')
      setNewPassword('')
      setConfirmPassword('')
    } catch (err: any) {
      const data = err?.response?.data
      setError(String(data?.message ?? data?.errors?.current_password?.[0] ?? err?.message ?? 'Could not change password.'))
    } finally {
      setSaving(false)
    }
  }

  useEffect(() => {
    const onKeyDown = (event: KeyboardEvent) => {
      const mod = event.metaKey || event.ctrlKey
      if (!mod) return
      const target = event.target as HTMLElement | null
      if (target && ['INPUT', 'TEXTAREA', 'SELECT'].includes(target.tagName)) return
      const key = event.key.toLowerCase()

      if (event.shiftKey && key === 'p') {
        event.preventDefault()
        navigate({ to: '/profile' })
      }
      if (event.shiftKey && key === 'b') {
        event.preventDefault()
        setBackgroundOpen(true)
      }
      if (event.shiftKey && key === 'd') {
        event.preventDefault()
        openPasswordModal()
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

  const avatarUrl = resolveAssetUrl(user?.avatarUrl)

  return (
    <>
    <DropdownMenu>
      <DropdownMenuTrigger
        className="flex size-8 shrink-0 items-center justify-center overflow-hidden rounded-full bg-primary text-xs font-semibold text-primary-foreground outline-none transition-colors hover:bg-primary/80 focus-visible:ring-2 focus-visible:ring-ring"
        aria-label="Open profile menu"
      >
        {avatarUrl ? (
          <img src={avatarUrl} alt={user?.name ?? 'Profile image'} className="size-8 object-cover" />
        ) : (
          initials(user?.name)
        )}
      </DropdownMenuTrigger>
      <DropdownMenuContent
        align="end"
        sideOffset={8}
        className="w-64 border border-border bg-popover p-1.5 shadow-xl"
      >
        <div className="flex items-center gap-2.5 px-2.5 py-2">
          <div className="flex size-9 shrink-0 items-center justify-center overflow-hidden rounded-full bg-primary text-xs font-semibold text-primary-foreground">
            {avatarUrl ? (
              <img src={avatarUrl} alt={user?.name ?? 'Profile image'} className="size-9 object-cover" />
            ) : (
              initials(user?.name)
            )}
          </div>
          <div className="min-w-0">
          <p className="truncate text-sm font-semibold text-foreground">
            {user?.name ?? 'Admin User'}
          </p>
          <p className="truncate text-xs text-muted-foreground">
            {user?.email ?? 'No email'}
          </p>
          </div>
        </div>
        <DropdownMenuSeparator />
        <DropdownMenuItem
          className="px-2.5 py-2"
          onClick={() => navigate({ to: '/profile' })}
        >
          Profile
          <DropdownMenuShortcut>⇧⌘P</DropdownMenuShortcut>
        </DropdownMenuItem>
        <DropdownMenuItem
          className="px-2.5 py-2"
          onClick={() => setBackgroundOpen(true)}
        >
          Change Background
          <DropdownMenuShortcut>⇧⌘B</DropdownMenuShortcut>
        </DropdownMenuItem>
        <DropdownMenuItem
          className="px-2.5 py-2"
          onClick={openPasswordModal}
        >
          Change Password
          <DropdownMenuShortcut>⇧⌘D</DropdownMenuShortcut>
        </DropdownMenuItem>
        <DropdownMenuItem className="px-2.5 py-2" onClick={() => navigate({ to: '/faqs' })}>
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
          onClick={() => navigate({ to: '/support' })}
        >
          Support Tickets
        </DropdownMenuItem>
        <DropdownMenuItem
          className="px-2.5 py-2"
          onClick={() => navigate({ to: '/help' })}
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

    <Modal isOpen={passwordOpen} onClose={() => setPasswordOpen(false)} title="Change password">
      <form onSubmit={handleChangePassword} style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem' }}>
        <label style={{ display: 'flex', flexDirection: 'column', gap: '0.25rem', fontSize: '0.875rem' }}>
          Current password
          <input
            type="password"
            className="rounded-lg border border-border bg-background px-3 py-2 text-foreground outline-none focus:border-ring"
            value={currentPassword}
            onChange={(e) => setCurrentPassword(e.target.value)}
            required
          />
        </label>
        <label style={{ display: 'flex', flexDirection: 'column', gap: '0.25rem', fontSize: '0.875rem' }}>
          New password
          <input
            type="password"
            className="rounded-lg border border-border bg-background px-3 py-2 text-foreground outline-none focus:border-ring"
            value={newPassword}
            onChange={(e) => setNewPassword(e.target.value)}
            minLength={6}
            required
          />
        </label>
        <label style={{ display: 'flex', flexDirection: 'column', gap: '0.25rem', fontSize: '0.875rem' }}>
          Confirm new password
          <input
            type="password"
            className="rounded-lg border border-border bg-background px-3 py-2 text-foreground outline-none focus:border-ring"
            value={confirmPassword}
            onChange={(e) => setConfirmPassword(e.target.value)}
            minLength={6}
            required
          />
        </label>
        {error && <p className="text-sm text-destructive">{error}</p>}
        <div style={{ display: 'flex', justifyContent: 'flex-end', gap: '0.5rem' }}>
          <button type="button" className="rounded border border-border px-3 py-1.5 text-sm" onClick={() => setPasswordOpen(false)}>
            Cancel
          </button>
          <button type="submit" className="rounded bg-primary px-3 py-1.5 text-sm text-primary-foreground" disabled={saving}>
            {saving ? 'Saving…' : 'Change password'}
          </button>
        </div>
      </form>
    </Modal>

    <ChangeBackgroundModal isOpen={backgroundOpen} onClose={() => setBackgroundOpen(false)} />
    </>
  )
}
