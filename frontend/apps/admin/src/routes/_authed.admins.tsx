import { useState } from 'react'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { createFileRoute } from '@tanstack/react-router'
import {
  PlatformUserCreateSchema,
  PlatformUserUpdateSchema,
  type PlatformUser,
  type PlatformUserRole,
} from '@aipt/shared'
import { apiErrorMessage, platformApi } from '../lib/api'
import { adminsQueryOptions, platformKeys } from '../features/platform/queries'
import { useAuth } from '../lib/authProvider'

export const Route = createFileRoute('/_authed/admins')({
  loader: ({ context }) => context.queryClient.ensureQueryData(adminsQueryOptions()),
  component: PlatformUsersPage,
})

const roles: { value: PlatformUserRole; label: string; hint: string }[] = [
  { value: 'admin', label: 'Admin', hint: 'Full access. Manages platform users and all tenants.' },
  { value: 'developer', label: 'Developer', hint: 'Technical staff. Views tenants. Cannot manage platform users.' },
  { value: 'maintainer', label: 'Maintainer', hint: 'Operations staff. Views tenants. Cannot manage platform users.' },
]

const roleLabels: Record<PlatformUserRole, string> = {
  admin: 'Admin',
  developer: 'Developer',
  maintainer: 'Maintainer',
}

function PlatformUsersPage() {
  const queryClient = useQueryClient()
  const { admin: currentAdmin, setAdmin } = useAuth()
  const canManage = currentAdmin?.role === 'admin'
  const { data, isPending, isError, error, refetch } = useQuery(adminsQueryOptions())
  const [name, setName] = useState('')
  const [email, setEmail] = useState('')
  const [role, setRole] = useState<PlatformUserRole>('developer')
  const [password, setPassword] = useState('')
  const [isActive, setIsActive] = useState(true)
  const [formError, setFormError] = useState('')
  const [message, setMessage] = useState('')

  const createMutation = useMutation({
    mutationFn: (input: { name: string; email: string; role: PlatformUserRole; password: string; isActive: boolean }) =>
      platformApi.admins.create(input),
    onSuccess: async () => {
      setName('')
      setEmail('')
      setRole('developer')
      setPassword('')
      setIsActive(true)
      setFormError('')
      setMessage('Platform user created.')
      await queryClient.invalidateQueries({ queryKey: platformKeys.admins() })
    },
    onError: (err) => {
      setMessage('')
      setFormError(apiErrorMessage(err))
    },
  })

  function handleCreate(event: React.FormEvent) {
    event.preventDefault()
    const parsed = PlatformUserCreateSchema.safeParse({ name, email, role, password, isActive })

    if (!parsed.success) {
      setFormError(parsed.error.issues[0]?.message ?? 'Check the form values.')
      return
    }

    setFormError('')
    createMutation.mutate({
      name: parsed.data.name,
      email: parsed.data.email,
      role: parsed.data.role ?? 'developer',
      password: parsed.data.password,
      isActive: parsed.data.isActive ?? true,
    })
  }

  if (isPending) {
    return <p className="muted">Loading platform users…</p>
  }

  if (isError) {
    return (
      <div className="alert alert-error">
        <p>{apiErrorMessage(error)}</p>
        <button type="button" className="btn btn-ghost" onClick={() => refetch()}>
          Retry
        </button>
      </div>
    )
  }

  return (
    <div className="stack">
      <div className="page-heading">
        <div>
          <h1>Platform users</h1>
          <p className="muted">
            People who run the SaaS platform: admins, developers and maintainers. Tenant users are the customers who
            bought a package.
          </p>
        </div>
      </div>

      {canManage ? (
        <section className="card">
          <h2>Add a platform user</h2>

          <form className="form-grid" onSubmit={handleCreate}>
            <label className="field">
              <span>Name</span>
              <input className="input" value={name} onChange={(event) => setName(event.target.value)} />
            </label>
            <label className="field">
              <span>Email</span>
              <input className="input" type="email" value={email} onChange={(event) => setEmail(event.target.value)} />
            </label>
            <label className="field">
              <span>Role</span>
              <select className="input" value={role} onChange={(event) => setRole(event.target.value as PlatformUserRole)}>
                {roles.map((item) => (
                  <option key={item.value} value={item.value}>
                    {item.label}
                  </option>
                ))}
              </select>
            </label>
            <label className="field">
              <span>Password</span>
              <input
                className="input"
                type="password"
                value={password}
                onChange={(event) => setPassword(event.target.value)}
                autoComplete="new-password"
              />
            </label>
            <label className="checkbox field-action">
              <input type="checkbox" checked={isActive} onChange={(event) => setIsActive(event.target.checked)} />
              <span>Active</span>
            </label>
            <div className="field field-action">
              <span>&nbsp;</span>
              <button type="submit" className="btn btn-primary" disabled={createMutation.isPending}>
                {createMutation.isPending ? 'Creating…' : 'Create platform user'}
              </button>
            </div>
          </form>

          <p className="muted small">Role: {roles.find((item) => item.value === role)?.hint}</p>

          {formError && <div className="alert alert-error">{formError}</div>}
          {message && <div className="alert alert-success">{message}</div>}
        </section>
      ) : (
        <div className="alert alert-info">Only a platform admin can create or change platform users.</div>
      )}

      <section className="card">
        <h2>All platform users</h2>

        <div className="table-wrap">
          <table className="table">
            <thead>
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Created</th>
                {canManage && <th />}
              </tr>
            </thead>
            <tbody>
              {data.map((admin) => (
                <AdminRow
                  key={admin.id}
                  admin={admin}
                  isCurrent={admin.id === currentAdmin?.id}
                  canManage={canManage}
                  onSaved={(saved) => {
                    queryClient.invalidateQueries({ queryKey: platformKeys.admins() })

                    if (saved.id === currentAdmin?.id) {
                      setAdmin(saved)
                    }
                  }}
                />
              ))}
            </tbody>
          </table>
        </div>
      </section>
    </div>
  )
}

function AdminRow({
  admin,
  isCurrent,
  canManage,
  onSaved,
}: {
  admin: PlatformUser
  isCurrent: boolean
  canManage: boolean
  onSaved: (admin: PlatformUser) => void
}) {
  const queryClient = useQueryClient()
  const [editing, setEditing] = useState(false)
  const [name, setName] = useState(admin.name)
  const [email, setEmail] = useState(admin.email)
  const [role, setRole] = useState<PlatformUserRole>(admin.role)
  const [password, setPassword] = useState('')
  const [isActive, setIsActive] = useState(admin.isActive)
  const [error, setError] = useState('')

  const mutation = useMutation({
    mutationFn: (input: { name?: string; email?: string; role?: PlatformUserRole; password?: string; isActive?: boolean }) =>
      platformApi.admins.update(admin.id, input),
    onSuccess: (saved) => {
      setEditing(false)
      setPassword('')
      setError('')
      onSaved(saved)
    },
    onError: (err) => setError(apiErrorMessage(err)),
  })

  const removeMutation = useMutation({
    mutationFn: () => platformApi.admins.remove(admin.id),
    onSuccess: async () => {
      await queryClient.invalidateQueries({ queryKey: platformKeys.admins() })
    },
    onError: (err) => setError(apiErrorMessage(err)),
  })

  function handleSave(event: React.FormEvent) {
    event.preventDefault()
    const parsed = PlatformUserUpdateSchema.safeParse({
      name,
      email,
      role: isCurrent ? 'admin' : role,
      isActive,
      password: password.trim() ? password : undefined,
    })

    if (!parsed.success) {
      setError(parsed.error.issues[0]?.message ?? 'Check the form values.')
      return
    }

    setError('')
    mutation.mutate(parsed.data)
  }

  if (editing) {
    return (
      <tr>
        <td colSpan={canManage ? 6 : 5}>
          <form className="form-grid" onSubmit={handleSave}>
            <label className="field">
              <span>Name</span>
              <input className="input" value={name} onChange={(event) => setName(event.target.value)} />
            </label>
            <label className="field">
              <span>Email</span>
              <input className="input" type="email" value={email} onChange={(event) => setEmail(event.target.value)} />
            </label>
            <label className="field">
              <span>Role</span>
              <select
                className="input"
                value={isCurrent ? 'admin' : role}
                disabled={isCurrent}
                onChange={(event) => setRole(event.target.value as PlatformUserRole)}
              >
                {roles.map((item) => (
                  <option key={item.value} value={item.value}>
                    {item.label}
                  </option>
                ))}
              </select>
            </label>
            <label className="field">
              <span>New password (optional)</span>
              <input
                className="input"
                type="password"
                value={password}
                onChange={(event) => setPassword(event.target.value)}
                autoComplete="new-password"
              />
            </label>
            <label className="checkbox field-action">
              <input
                type="checkbox"
                checked={isActive}
                disabled={isCurrent}
                onChange={(event) => setIsActive(event.target.checked)}
              />
              <span>Active</span>
            </label>
            <div className="field field-action">
              <span>&nbsp;</span>
              <div className="row">
                <button type="submit" className="btn btn-primary btn-small" disabled={mutation.isPending}>
                  Save
                </button>
                <button type="button" className="btn btn-ghost btn-small" onClick={() => setEditing(false)}>
                  Cancel
                </button>
              </div>
            </div>
            {error && <div className="alert alert-error">{error}</div>}
          </form>
        </td>
      </tr>
    )
  }

  return (
    <tr>
      <td>
        {admin.name}
        {isCurrent && <span className="badge badge-active small-badge">you</span>}
      </td>
      <td>{admin.email}</td>
      <td>
        <span className={`badge badge-role-${admin.role}`}>{roleLabels[admin.role]}</span>
      </td>
      <td>
        <span className={`badge badge-${admin.isActive ? 'active' : 'suspended'}`}>{admin.isActive ? 'active' : 'inactive'}</span>
      </td>
      <td className="muted">{admin.createdAt ? new Date(admin.createdAt).toLocaleDateString() : '—'}</td>
      {canManage && (
        <td className="table-actions">
          <button type="button" className="btn btn-ghost btn-small" onClick={() => setEditing(true)}>
            Edit
          </button>
          {!isCurrent && (
            <button
              type="button"
              className="btn btn-ghost btn-small"
              onClick={() => {
                if (window.confirm('Delete this platform user?')) removeMutation.mutate()
              }}
              disabled={removeMutation.isPending}
            >
              Delete
            </button>
          )}
        </td>
      )}
    </tr>
  )
}
