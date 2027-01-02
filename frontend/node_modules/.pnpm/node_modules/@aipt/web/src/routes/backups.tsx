import { useState } from 'react'
import { createFileRoute } from '@tanstack/react-router'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { API } from '@aipt/shared'
import { z } from 'zod'
import { getApiErrorMessage } from '@aipt/shared/lib/api-error'
import { useAuth } from '../lib/authProvider'

export const Route = createFileRoute('/backups')({
  component: BackupsPage,
})

const backupSchema = z.object({
  id: z.string(),
  companyId: z.string(),
  database: z.string(),
  createdAt: z.string(),
  size: z.number(),
  tableCount: z.number(),
  rowCount: z.number(),
  schemas: z.array(z.string()),
})

type Backup = z.infer<typeof backupSchema>

function formatSize(bytes: number) {
  if (bytes < 1024) return `${bytes} B`
  if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`
  return `${(bytes / (1024 * 1024)).toFixed(2)} MB`
}

function BackupsPage() {
  const { company } = useAuth()
  const queryClient = useQueryClient()
  const [error, setError] = useState('')
  const [message, setMessage] = useState('')
  const queryKey = ['company', 'database', 'backups'] as const

  const backupsQuery = useQuery({
    queryKey,
    queryFn: async () => {
      const response = await API.companyDatabase.backups()
      const parsed = z.array(backupSchema).safeParse(response?.data ?? [])
      return parsed.success ? parsed.data : []
    },
  })

  const createMutation = useMutation({
    mutationFn: () => API.companyDatabase.createBackup(),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey })
      setError('')
      setMessage('Database backup created.')
    },
    onError: (err) => {
      setMessage('')
      setError(getApiErrorMessage(err, 'Could not create database backup'))
    },
  })

  const restoreMutation = useMutation({
    mutationFn: (backupId: string) => API.companyDatabase.restoreBackup(backupId),
    onSuccess: () => {
      setError('')
      setMessage('Database backup restored.')
    },
    onError: (err) => {
      setMessage('')
      setError(getApiErrorMessage(err, 'Could not restore database backup'))
    },
  })

  const handleDownload = async (backup: Backup) => {
    try {
      setError('')
      const blob = await API.companyDatabase.downloadBackup(backup.id)
      const url = URL.createObjectURL(blob)
      const link = document.createElement('a')
      link.href = url
      link.download = `${backup.id}.json`
      document.body.appendChild(link)
      link.click()
      link.remove()
      URL.revokeObjectURL(url)
    } catch (err) {
      setError(getApiErrorMessage(err, 'Could not download database backup'))
    }
  }

  if (!company) {
    return (
      <div className="mx-auto max-w-4xl rounded-xl border border-border bg-card p-6">
        <h1 className="text-xl font-semibold text-foreground">Database backup and restore</h1>
        <p className="mt-2 text-sm text-muted-foreground">
          Select a company to manage database backups.
        </p>
      </div>
    )
  }

  return (
    <div className="mx-auto max-w-4xl space-y-4">
      <div className="rounded-xl border border-border bg-card p-5">
        <div className="flex flex-wrap items-start justify-between gap-3">
          <div>
            <h1 className="text-xl font-semibold text-foreground">Database backup and restore</h1>
            <p className="mt-1 text-sm text-muted-foreground">
              Company: <strong className="text-foreground">{company.name}</strong>
              {company.databaseName ? ` · ${company.databaseName}` : ''}
            </p>
            <p className="mt-1 text-xs text-muted-foreground">
              Restore replaces current company database data with the selected backup.
            </p>
          </div>
          <button
            type="button"
            disabled={createMutation.isPending}
            onClick={() => {
              setError('')
              setMessage('')
              createMutation.mutate()
            }}
            className="rounded-lg bg-primary px-3 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/80 disabled:opacity-60"
          >
            {createMutation.isPending ? 'Backing up...' : 'Create backup'}
          </button>
        </div>

        {error && <p className="mt-3 text-sm text-destructive">{error}</p>}
        {message && <p className="mt-3 text-sm text-emerald-600 dark:text-emerald-400">{message}</p>}

        <div className="mt-4 grid gap-2">
          {backupsQuery.isPending ? (
            <p className="text-sm text-muted-foreground">Loading backups…</p>
          ) : backupsQuery.isError ? (
            <p className="text-sm text-destructive">
              {getApiErrorMessage(backupsQuery.error, 'Could not load backups')}
            </p>
          ) : (backupsQuery.data ?? []).length === 0 ? (
            <p className="text-sm text-muted-foreground">No backups yet for this company.</p>
          ) : (
            (backupsQuery.data ?? []).map((backup) => (
              <div
                key={backup.id}
                className="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-border bg-muted/30 px-3 py-2.5 text-sm"
              >
                <div className="grid gap-0.5">
                  <span className="font-medium text-foreground">
                    {new Date(backup.createdAt).toLocaleString()}
                  </span>
                  <span className="text-xs text-muted-foreground">
                    {formatSize(backup.size)} · {backup.tableCount} tables · {backup.rowCount} rows
                  </span>
                </div>
                <div className="flex flex-wrap items-center gap-2">
                  <button
                    type="button"
                    onClick={() => handleDownload(backup)}
                    className="rounded-lg border border-border px-3 py-1.5 text-xs font-medium text-foreground hover:bg-accent"
                  >
                    Download
                  </button>
                  <button
                    type="button"
                    disabled={restoreMutation.isPending}
                    onClick={() => {
                      if (!window.confirm('Restore this backup? Current company database data will be replaced.')) return
                      setError('')
                      setMessage('')
                      restoreMutation.mutate(backup.id)
                    }}
                    className="rounded-lg border border-destructive/40 bg-destructive/10 px-3 py-1.5 text-xs font-medium text-destructive hover:bg-destructive/20 disabled:opacity-60"
                  >
                    {restoreMutation.isPending ? 'Restoring...' : 'Restore'}
                  </button>
                </div>
              </div>
            ))
          )}
        </div>
      </div>
    </div>
  )
}
