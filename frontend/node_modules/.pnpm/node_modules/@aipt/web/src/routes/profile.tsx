import { createFileRoute } from '@tanstack/react-router'
import { useQuery } from '@tanstack/react-query'
import { useState } from 'react'
import { API } from '@aipt/shared'
import { Spinner } from '../components/Spinner'

export const Route = createFileRoute('/profile')({
  component: ProfilePage,
})

function ProfilePage() {
  const { data, isLoading, error } = useQuery({
    queryKey: ['me'],
    queryFn: API.auth.me,
    enabled: !!localStorage.getItem('token'),
  })

  const [currentPassword, setCurrentPassword] = useState('')
  const [newPassword, setNewPassword] = useState('')
  const [confirmPassword, setConfirmPassword] = useState('')
  const [saving, setSaving] = useState(false)
  const [message, setMessage] = useState('')
  const [errorMessage, setErrorMessage] = useState('')

  if (isLoading) {
    return (
      <div className="flex flex-col items-center gap-2 p-12 text-muted-foreground">
        <Spinner />
        <p>Loading profile…</p>
      </div>
    )
  }

  if (error) {
    return (
      <div className="p-8 text-center text-destructive">
        <p>Error loading profile.</p>
      </div>
    )
  }

  const user = data?.user ?? null

  async function handleSubmit(event: React.FormEvent) {
    event.preventDefault()
    if (newPassword !== confirmPassword) {
      setErrorMessage('Passwords do not match.')
      return
    }
    setErrorMessage('')
    setMessage('')
    setSaving(true)
    try {
      await API.auth.changePassword({
        current_password: currentPassword,
        new_password: newPassword,
        new_password_confirmation: confirmPassword,
      })
      setMessage('Password changed successfully.')
      setCurrentPassword('')
      setNewPassword('')
      setConfirmPassword('')
    } catch (err: any) {
      const data = err?.response?.data
      setErrorMessage(String(data?.message ?? data?.errors?.current_password?.[0] ?? err?.message ?? 'Could not change password.'))
    } finally {
      setSaving(false)
    }
  }

  return (
    <div className="space-y-5">
      <div>
        <h1 className="text-2xl font-semibold tracking-tight">Profile</h1>
        <p className="mt-1 text-sm text-muted-foreground">Your account details</p>
      </div>

      <section className="rounded-xl border border-border bg-card p-5">
        <h3 className="text-sm font-semibold text-primary">Account</h3>
        <div className="mt-3 space-y-1 text-sm text-muted-foreground">
          <div><strong className="text-foreground">Name:</strong> {user?.name ?? '—'}</div>
          <div><strong className="text-foreground">Email:</strong> {user?.email ?? '—'}</div>
          <div><strong className="text-foreground">Role:</strong> {user?.role ?? '—'}</div>
        </div>
      </section>

      <section className="rounded-xl border border-border bg-card p-5">
        <h3 className="text-sm font-semibold text-primary">Change password</h3>
        <form onSubmit={handleSubmit} className="mt-3 flex flex-col gap-3">
          <label className="flex flex-col gap-1 text-sm">
            Current password
            <input
              type="password"
              className="rounded-lg border border-border bg-background px-3 py-2"
              value={currentPassword}
              onChange={(e) => setCurrentPassword(e.target.value)}
              required
            />
          </label>
          <label className="flex flex-col gap-1 text-sm">
            New password
            <input
              type="password"
              className="rounded-lg border border-border bg-background px-3 py-2"
              value={newPassword}
              onChange={(e) => setNewPassword(e.target.value)}
              required
            />
          </label>
          <label className="flex flex-col gap-1 text-sm">
            Confirm new password
            <input
              type="password"
              className="rounded-lg border border-border bg-background px-3 py-2"
              value={confirmPassword}
              onChange={(e) => setConfirmPassword(e.target.value)}
              required
            />
          </label>
          {errorMessage && <p className="text-sm text-destructive">{errorMessage}</p>}
          {message && <p className="text-sm text-emerald-500">{message}</p>}
          <button
            type="submit"
            className="w-fit rounded-lg bg-primary px-4 py-2 text-sm text-primary-foreground"
            disabled={saving}
          >
            {saving ? 'Saving…' : 'Change password'}
          </button>
        </form>
      </section>
    </div>
  )
}