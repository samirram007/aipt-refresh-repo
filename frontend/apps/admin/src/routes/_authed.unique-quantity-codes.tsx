import { useState } from 'react'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { createFileRoute } from '@tanstack/react-router'
import {
  UniqueQuantityCodeCreateSchema,
  UniqueQuantityCodeUpdateSchema,
  type UniqueQuantityCode,
} from '@aipt/shared'
import { apiErrorMessage, platformApi } from '../lib/api'
import { uniqueQuantityCodesQueryOptions } from '../features/platform/queries'

export const Route = createFileRoute('/_authed/unique-quantity-codes')({
  component: UniqueQuantityCodesPage,
})

function UniqueQuantityCodesPage() {
  const queryClient = useQueryClient()
  const { data, isPending, isError, error, refetch } = useQuery(uniqueQuantityCodesQueryOptions())

  const [name, setName] = useState('')
  const [code, setCode] = useState('')
  const [quantityType, setQuantityType] = useState('')
  const [description, setDescription] = useState('')
  const [status, setStatus] = useState('active')
  const [icon, setIcon] = useState('')
  const [formError, setFormError] = useState('')
  const [message, setMessage] = useState('')

  const createMutation = useMutation({
    mutationFn: (input: {
      name: string
      code: string
      quantityType?: string
      description?: string | null
      status?: string
      icon?: string | null
    }) => platformApi.uniqueQuantityCodes.create(input),
    onSuccess: async () => {
      setName('')
      setCode('')
      setQuantityType('')
      setDescription('')
      setStatus('active')
      setIcon('')
      setFormError('')
      setMessage('Unique quantity code created.')
      await queryClient.invalidateQueries({ queryKey: uniqueQuantityCodesQueryOptions().queryKey })
    },
    onError: (err) => {
      setMessage('')
      setFormError(apiErrorMessage(err))
    },
  })

  function handleCreate(event: React.FormEvent) {
    event.preventDefault()
    const parsed = UniqueQuantityCodeCreateSchema.safeParse({
      name,
      code,
      quantityType: quantityType || undefined,
      description: description || undefined,
      status,
      icon: icon || undefined,
    })

    if (!parsed.success) {
      setFormError(parsed.error.issues[0]?.message ?? 'Check the form values.')
      return
    }

    setFormError('')
    createMutation.mutate({
      name: parsed.data.name,
      code: parsed.data.code,
      quantityType: parsed.data.quantityType,
      description: parsed.data.description,
      status: parsed.data.status,
      icon: parsed.data.icon,
    })
  }

  if (isPending) {
    return <p className="muted">Loading unique quantity codes…</p>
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

  const quantityTypes = ['Measure', 'Count', 'Weight', 'Volume', 'Length', 'Area', 'Time']

  return (
    <div className="stack">
      <div className="page-heading">
        <div>
          <h1>Unique Quantity Codes</h1>
          <p className="muted">
            Units of measure used across stock items and stock units (for example kilogram, piece, litre).
          </p>
        </div>
      </div>

      <section className="card">
        <h2>Add a unique quantity code</h2>

        <form className="form-grid" onSubmit={handleCreate}>
          <label className="field">
            <span>Name</span>
            <input className="input" value={name} onChange={(event) => setName(event.target.value)} required />
          </label>
          <label className="field">
            <span>Code</span>
            <input
              className="input mono"
              value={code}
              onChange={(event) => setCode(event.target.value.toUpperCase())}
              placeholder="KG"
              required
            />
          </label>
          <label className="field">
            <span>Quantity type</span>
            <select className="input" value={quantityType} onChange={(event) => setQuantityType(event.target.value)}>
              <option value="">Select type</option>
              {quantityTypes.map((value) => (
                <option key={value} value={value}>
                  {value}
                </option>
              ))}
            </select>
          </label>
          <label className="field">
            <span>Description</span>
            <input
              className="input"
              value={description}
              onChange={(event) => setDescription(event.target.value)}
              placeholder="Optional"
            />
          </label>
          <label className="field">
            <span>Status</span>
            <input className="input" value={status} onChange={(event) => setStatus(event.target.value)} />
          </label>
          <label className="field">
            <span>Icon</span>
            <input className="input" value={icon} onChange={(event) => setIcon(event.target.value)} placeholder="Optional" />
          </label>
          <div className="field field-action">
            <span>&nbsp;</span>
            <button type="submit" className="btn btn-primary" disabled={createMutation.isPending}>
              {createMutation.isPending ? 'Creating…' : 'Create quantity code'}
            </button>
          </div>
        </form>

        {formError && <div className="alert alert-error">{formError}</div>}
        {message && <div className="alert alert-success">{message}</div>}
      </section>

      <section className="card">
        <h2>All unique quantity codes</h2>

        <div className="table-wrap">
          <table className="table">
            <thead>
              <tr>
                <th>Name</th>
                <th>Code</th>
                <th>Type</th>
                <th>Status</th>
                <th>Icon</th>
                <th />
              </tr>
            </thead>
            <tbody>
              {data.map((item) => (
                <UniqueQuantityCodeRow
                  key={item.id}
                  item={item}
                  onSaved={() => {
                    queryClient.invalidateQueries({ queryKey: uniqueQuantityCodesQueryOptions().queryKey })
                  }}
                />
              ))}
            </tbody>
          </table>
        </div>

        {data.length === 0 && <p className="muted small">No unique quantity codes yet.</p>}
      </section>
    </div>
  )
}

function UniqueQuantityCodeRow({
  item,
  onSaved,
}: {
  item: UniqueQuantityCode
  onSaved: () => void
}) {
  const queryClient = useQueryClient()
  const [editing, setEditing] = useState(false)
  const [name, setName] = useState(item.name)
  const [code, setCode] = useState(item.code)
  const [quantityType, setQuantityType] = useState(item.quantityType ?? '')
  const [description, setDescription] = useState(item.description ?? '')
  const [status, setStatus] = useState(item.status)
  const [icon, setIcon] = useState(item.icon ?? '')
  const [error, setError] = useState('')

  const mutation = useMutation({
    mutationFn: (input: {
      name?: string
      code?: string
      quantityType?: string
      description?: string | null
      status?: string
      icon?: string | null
    }) => platformApi.uniqueQuantityCodes.update(item.id, input),
    onSuccess: () => {
      setEditing(false)
      setError('')
      onSaved()
    },
    onError: (err) => setError(apiErrorMessage(err)),
  })

  const removeMutation = useMutation({
    mutationFn: () => platformApi.uniqueQuantityCodes.remove(item.id),
    onSuccess: async () => {
      await queryClient.invalidateQueries({ queryKey: uniqueQuantityCodesQueryOptions().queryKey })
    },
    onError: (err) => setError(apiErrorMessage(err)),
  })

  function handleSave(event: React.FormEvent) {
    event.preventDefault()
    const parsed = UniqueQuantityCodeUpdateSchema.safeParse({
      name,
      code,
      quantityType: quantityType || undefined,
      description: description || undefined,
      status,
      icon: icon || undefined,
    })

    if (!parsed.success) {
      setError(parsed.error.issues[0]?.message ?? 'Check the form values.')
      return
    }

    setError('')
    mutation.mutate({
      name: parsed.data.name,
      code: parsed.data.code,
      quantityType: parsed.data.quantityType,
      description: parsed.data.description,
      status: parsed.data.status,
      icon: parsed.data.icon,
    })
  }

  if (editing) {
    return (
      <tr>
        <td colSpan={6}>
          <form className="form-grid" onSubmit={handleSave}>
            <label className="field">
              <span>Name</span>
              <input className="input" value={name} onChange={(event) => setName(event.target.value)} required />
            </label>
            <label className="field">
              <span>Code</span>
              <input className="input mono" value={code} onChange={(event) => setCode(event.target.value.toUpperCase())} required />
            </label>
            <label className="field">
              <span>Quantity type</span>
              <select className="input" value={quantityType} onChange={(event) => setQuantityType(event.target.value)}>
                <option value="">Select type</option>
                {['Measure', 'Count', 'Weight', 'Volume', 'Length', 'Area', 'Time'].map((value) => (
                  <option key={value} value={value}>{value}</option>
                ))}
              </select>
            </label>
            <label className="field">
              <span>Description</span>
              <input className="input" value={description} onChange={(event) => setDescription(event.target.value)} placeholder="Optional" />
            </label>
            <label className="field">
              <span>Status</span>
              <input className="input" value={status} onChange={(event) => setStatus(event.target.value)} />
            </label>
            <label className="field">
              <span>Icon</span>
              <input className="input" value={icon} onChange={(event) => setIcon(event.target.value)} placeholder="Optional" />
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
      <td>{item.name}</td>
      <td className="mono">{item.code}</td>
      <td>{item.quantityType ?? '—'}</td>
      <td>
        <span className={`badge badge-${item.status ?? 'unknown'}`}>{item.status ?? 'unknown'}</span>
      </td>
      <td className="muted">{item.icon ?? '—'}</td>
      <td className="table-actions">
        <button type="button" className="btn btn-ghost btn-small" onClick={() => setEditing(true)}>
          Edit
        </button>
        <button
          type="button"
          className="btn btn-ghost btn-small"
          onClick={() => {
            if (window.confirm('Delete this unique quantity code?')) removeMutation.mutate()
          }}
          disabled={removeMutation.isPending}
        >
          Delete
        </button>
      </td>
    </tr>
  )
}
