import { useEffect, useRef, useState } from 'react'
import { createFileRoute, Link } from '@tanstack/react-router'
import { useQuery } from '@tanstack/react-query'
import { API, resolveAssetUrl, toast } from '@aipt/shared'
import {
  Building2Icon,
  KeyRoundIcon,
  MailIcon,
  ShieldCheckIcon,
  UserIcon,
} from '@aipt/shared/ui/icons'
import { Spinner } from '../components/Spinner'
import { useAuth } from '../lib/authProvider'

export const Route = createFileRoute('/profile')({
  component: ProfilePage,
})

function initials(name?: string | null) {
  const parts = (name ?? '').trim().split(/\s+/).filter(Boolean)
  if (!parts.length) return 'U'
  return parts.slice(0, 2).map((part) => part[0]?.toUpperCase() ?? '').join('')
}

function formatDate(value?: string | null) {
  if (!value) return '—'
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) return value
  return date.toLocaleDateString(undefined, { day: '2-digit', month: 'short', year: 'numeric' })
}

function ProfilePage() {
  const { user, tenant, company, refreshMe } = useAuth()
  const { data, isLoading, error } = useQuery({
    queryKey: ['me'],
    queryFn: API.auth.me,
    enabled: !!localStorage.getItem('token'),
  })

  const profile = data?.user ?? user

  const [name, setName] = useState('')
  const [email, setEmail] = useState('')
  const [savingProfile, setSavingProfile] = useState(false)
  const [profileError, setProfileError] = useState('')
  const [profileMessage, setProfileMessage] = useState('')
  const [savingAvatar, setSavingAvatar] = useState(false)
  const [avatarError, setAvatarError] = useState('')
  const avatarInputRef = useRef<HTMLInputElement>(null)

  const [currentPassword, setCurrentPassword] = useState('')
  const [newPassword, setNewPassword] = useState('')
  const [confirmPassword, setConfirmPassword] = useState('')
  const [savingPassword, setSavingPassword] = useState(false)
  const [passwordError, setPasswordError] = useState('')
  const [passwordMessage, setPasswordMessage] = useState('')

  useEffect(() => {
    if (!profile) return
    setName(profile.name ?? '')
    setEmail(profile.email ?? '')
  }, [profile])

  if (isLoading && !profile) {
    return (
      <div className="flex flex-col items-center gap-2 p-12 text-muted-foreground">
        <Spinner />
        <p>Loading profile…</p>
      </div>
    )
  }

  if (error && !profile) {
    return (
      <div className="p-8 text-center text-destructive">
        <p>Error loading profile.</p>
      </div>
    )
  }

  async function handleAvatarChange(event: React.ChangeEvent<HTMLInputElement>) {
    const file = event.target.files?.[0]
    event.target.value = ''
    if (!file) return

    setAvatarError('')
    if (!file.type.startsWith('image/')) {
      setAvatarError('Choose an image file.')
      return
    }
    if (file.size > 2 * 1024 * 1024) {
      setAvatarError('Profile image must be 2 MB or smaller.')
      return
    }

    setSavingAvatar(true)
    try {
      await API.auth.uploadAvatar(file)
      await refreshMe()
      toast.success('Profile image updated.')
    } catch (err: any) {
      const payload = err?.response?.data
      const validation = payload?.errors ? Object.values(payload.errors).flat()[0] : undefined
      setAvatarError(String(validation ?? payload?.message ?? err?.message ?? 'Could not update profile image.'))
    } finally {
      setSavingAvatar(false)
    }
  }

  async function handleRemoveAvatar() {
    setAvatarError('')
    setSavingAvatar(true)
    try {
      await API.auth.removeAvatar()
      await refreshMe()
      toast.success('Profile image removed.')
    } catch (err: any) {
      const payload = err?.response?.data
      setAvatarError(String(payload?.message ?? err?.message ?? 'Could not remove profile image.'))
    } finally {
      setSavingAvatar(false)
    }
  }

  async function handleProfileSubmit(event: React.FormEvent) {
    event.preventDefault()
    setProfileError('')
    setProfileMessage('')

    if (!name.trim()) {
      setProfileError('Name is required.')
      return
    }
    if (!email.trim() || !email.includes('@')) {
      setProfileError('Enter a valid email address.')
      return
    }

    setSavingProfile(true)
    try {
      await API.auth.updateProfile({ name: name.trim(), email: email.trim() })
      await refreshMe()
      setProfileMessage('Profile updated successfully.')
      toast.success('Profile updated.')
    } catch (err: any) {
      const payload = err?.response?.data
      const validation = payload?.errors ? Object.values(payload.errors).flat()[0] : undefined
      setProfileError(String(validation ?? payload?.message ?? err?.message ?? 'Could not update profile.'))
    } finally {
      setSavingProfile(false)
    }
  }

  async function handlePasswordSubmit(event: React.FormEvent) {
    event.preventDefault()
    setPasswordError('')
    setPasswordMessage('')

    if (newPassword.length < 6) {
      setPasswordError('New password must be at least 6 characters.')
      return
    }
    if (newPassword !== confirmPassword) {
      setPasswordError('Passwords do not match.')
      return
    }

    setSavingPassword(true)
    try {
      await API.auth.changePassword({
        current_password: currentPassword,
        new_password: newPassword,
        new_password_confirmation: confirmPassword,
      })
      setPasswordMessage('Password changed successfully.')
      toast.success('Password changed.')
      setCurrentPassword('')
      setNewPassword('')
      setConfirmPassword('')
    } catch (err: any) {
      const payload = err?.response?.data
      const validation = payload?.errors
        ? Object.values(payload.errors).flat()[0]
        : undefined
      setPasswordError(String(validation ?? payload?.message ?? err?.message ?? 'Could not change password.'))
    } finally {
      setSavingPassword(false)
    }
  }

  const inputClass =
    'w-full rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground outline-none transition-colors placeholder:text-muted-foreground focus:border-ring focus:ring-2 focus:ring-ring/20'
  const avatarUrl = resolveAssetUrl(profile?.avatarUrl)

  return (
    <div className="mx-auto max-w-5xl space-y-6">
      <div className="flex flex-wrap items-start justify-between gap-3">
        <div>
          <h1 className="text-2xl font-semibold tracking-tight text-foreground">Profile</h1>
          <p className="mt-1 text-sm text-muted-foreground">
            Manage your account details and password.
          </p>
        </div>
        <Link
          to="/settings"
          className="rounded-lg border border-border bg-card px-3 py-2 text-sm font-medium text-foreground transition-colors hover:bg-accent"
        >
          Open settings
        </Link>
      </div>

      <section className="overflow-hidden rounded-2xl border border-border bg-card">
        <div className="flex flex-wrap items-center gap-4 border-b border-border bg-accent/40 p-5">
          <div className="flex size-16 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-primary text-xl font-bold text-primary-foreground shadow-sm">
            {avatarUrl ? (
              <img src={avatarUrl} alt={profile?.name ?? 'Profile image'} className="size-16 object-cover" />
            ) : (
              initials(profile?.name)
            )}
          </div>
          <div className="min-w-0 flex-1">
            <h2 className="truncate text-lg font-semibold text-foreground">{profile?.name ?? 'User'}</h2>
            <p className="truncate text-sm text-muted-foreground">{profile?.email ?? '—'}</p>
            <div className="mt-2 flex flex-wrap items-center gap-2 text-[11px]">
              <span className="inline-flex items-center gap-1 rounded-full border border-border bg-background px-2 py-0.5 font-medium capitalize text-foreground">
                <ShieldCheckIcon className="size-3" />
                {profile?.role ?? 'user'}
              </span>
              {company?.name ? (
                <span className="inline-flex items-center gap-1 rounded-full border border-border bg-background px-2 py-0.5 font-medium text-foreground">
                  <Building2Icon className="size-3" />
                  {company.name}
                </span>
              ) : null}
            </div>
            <div className="mt-3 flex flex-wrap items-center gap-2">
              <input
                ref={avatarInputRef}
                type="file"
                accept="image/png,image/jpeg,image/gif,image/webp"
                className="hidden"
                onChange={handleAvatarChange}
              />
              <button
                type="button"
                onClick={() => avatarInputRef.current?.click()}
                disabled={savingAvatar}
                className="rounded-lg bg-primary px-3 py-1.5 text-xs font-medium text-primary-foreground transition-opacity hover:opacity-90 disabled:opacity-60"
              >
                {savingAvatar ? 'Uploading…' : avatarUrl ? 'Change photo' : 'Upload photo'}
              </button>
              {avatarUrl ? (
                <button
                  type="button"
                  onClick={handleRemoveAvatar}
                  disabled={savingAvatar}
                  className="rounded-lg border border-border bg-background px-3 py-1.5 text-xs font-medium text-foreground transition-colors hover:bg-destructive/10 hover:text-destructive disabled:opacity-60"
                >
                  Remove photo
                </button>
              ) : null}
              <span className="text-[11px] text-muted-foreground">JPG, PNG, GIF or WebP · max 2 MB</span>
            </div>
            {avatarError ? (
              <p role="alert" className="mt-2 text-xs text-destructive">{avatarError}</p>
            ) : null}
          </div>
        </div>

        <dl className="grid gap-4 p-5 text-sm sm:grid-cols-3">
          <div className="rounded-xl border border-border bg-background/60 p-3">
            <dt className="flex items-center gap-1.5 text-xs text-muted-foreground">
              <Building2Icon className="size-3.5" /> Tenant
            </dt>
            <dd className="mt-1 truncate font-medium text-foreground">{tenant?.name ?? '—'}</dd>
          </div>
          <div className="rounded-xl border border-border bg-background/60 p-3">
            <dt className="flex items-center gap-1.5 text-xs text-muted-foreground">
              <MailIcon className="size-3.5" /> Email
            </dt>
            <dd className="mt-1 truncate font-medium text-foreground">{profile?.email ?? '—'}</dd>
          </div>
          <div className="rounded-xl border border-border bg-background/60 p-3">
            <dt className="flex items-center gap-1.5 text-xs text-muted-foreground">
              <UserIcon className="size-3.5" /> Member since
            </dt>
            <dd className="mt-1 font-medium text-foreground">{formatDate(profile?.createdAt)}</dd>
          </div>
        </dl>
      </section>

      <div className="grid gap-5 lg:grid-cols-2">
        <section className="rounded-2xl border border-border bg-card p-5">
          <div className="flex items-start gap-3">
            <div className="flex size-9 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
              <UserIcon className="size-4" />
            </div>
            <div>
              <h3 className="text-sm font-semibold text-foreground">Account details</h3>
              <p className="mt-0.5 text-xs text-muted-foreground">
                Update the name and email shown across the ERP.
              </p>
            </div>
          </div>

          <form onSubmit={handleProfileSubmit} className="mt-4 flex flex-col gap-3">
            <label className="flex flex-col gap-1.5 text-sm text-foreground">
              Full name
              <input
                className={inputClass}
                value={name}
                onChange={(event) => setName(event.target.value)}
                placeholder="Your full name"
                required
              />
            </label>
            <label className="flex flex-col gap-1.5 text-sm text-foreground">
              Email address
              <input
                type="email"
                className={inputClass}
                value={email}
                onChange={(event) => setEmail(event.target.value)}
                placeholder="name@company.com"
                required
              />
            </label>

            {profileError && (
              <div role="alert" className="rounded-lg border border-destructive/40 bg-destructive/10 px-3 py-2 text-xs text-destructive">
                {profileError}
              </div>
            )}
            {profileMessage && (
              <div role="status" className="rounded-lg border border-emerald-500/40 bg-emerald-500/10 px-3 py-2 text-xs text-emerald-500">
                {profileMessage}
              </div>
            )}

            <button
              type="submit"
              disabled={savingProfile}
              className="w-fit rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-opacity hover:opacity-90 disabled:opacity-60"
            >
              {savingProfile ? 'Saving…' : 'Save profile'}
            </button>
          </form>
        </section>

        <section className="rounded-2xl border border-border bg-card p-5">
          <div className="flex items-start gap-3">
            <div className="flex size-9 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
              <KeyRoundIcon className="size-4" />
            </div>
            <div>
              <h3 className="text-sm font-semibold text-foreground">Change password</h3>
              <p className="mt-0.5 text-xs text-muted-foreground">
                Use at least 6 characters. You stay signed in after the change.
              </p>
            </div>
          </div>

          <form onSubmit={handlePasswordSubmit} className="mt-4 flex flex-col gap-3">
            <label className="flex flex-col gap-1.5 text-sm text-foreground">
              Current password
              <input
                type="password"
                autoComplete="current-password"
                className={inputClass}
                value={currentPassword}
                onChange={(event) => setCurrentPassword(event.target.value)}
                required
              />
            </label>
            <label className="flex flex-col gap-1.5 text-sm text-foreground">
              New password
              <input
                type="password"
                autoComplete="new-password"
                className={inputClass}
                value={newPassword}
                onChange={(event) => setNewPassword(event.target.value)}
                minLength={6}
                required
              />
            </label>
            <label className="flex flex-col gap-1.5 text-sm text-foreground">
              Confirm new password
              <input
                type="password"
                autoComplete="new-password"
                className={inputClass}
                value={confirmPassword}
                onChange={(event) => setConfirmPassword(event.target.value)}
                minLength={6}
                required
              />
            </label>

            {passwordError && (
              <div role="alert" className="rounded-lg border border-destructive/40 bg-destructive/10 px-3 py-2 text-xs text-destructive">
                {passwordError}
              </div>
            )}
            {passwordMessage && (
              <div role="status" className="rounded-lg border border-emerald-500/40 bg-emerald-500/10 px-3 py-2 text-xs text-emerald-500">
                {passwordMessage}
              </div>
            )}

            <button
              type="submit"
              disabled={savingPassword}
              className="w-fit rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-opacity hover:opacity-90 disabled:opacity-60"
            >
              {savingPassword ? 'Saving…' : 'Change password'}
            </button>
          </form>
        </section>
      </div>
    </div>
  )
}
