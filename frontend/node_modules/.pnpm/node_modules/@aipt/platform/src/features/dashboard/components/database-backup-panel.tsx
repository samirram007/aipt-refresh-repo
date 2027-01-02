import { useState } from 'react'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { API } from '@aipt/shared'
import { z } from 'zod'
import { getApiErrorMessage } from '@aipt/shared/lib/api-error'
import { Button } from '@aipt/shared/components/ui/button'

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

export function DatabaseBackupPanel({ companyId }: { companyId: string }) {
  const queryClient = useQueryClient()
  const [error, setError] = useState('')
  const [message, setMessage] = useState('')
  const queryKey = ['tenant', 'companies', companyId, 'database-backups'] as const

  const backupsQuery = useQuery({
    queryKey,
    queryFn: async () => {
      const response = await API.tenant.companies.database.backups(companyId)
      const parsed = z.array(backupSchema).safeParse(response?.data ?? [])
      return parsed.success ? parsed.data : []
    },
  })

  const createMutation = useMutation({
    mutationFn: () => API.tenant.companies.database.createBackup(companyId),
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
    mutationFn: (backupId: string) =>
      API.tenant.companies.database.restoreBackup(companyId, backupId),
    onSuccess: () => {
      setError('')
      setMessage('Database backup restored. Reload the company app to see restored data.')
    },
    onError: (err) => {
      setMessage('')
      setError(getApiErrorMessage(err, 'Could not restore database backup'))
    },
  })

  const handleDownload = async (backup: Backup) => {
    try {
      setError('')
      const blob = await API.tenant.companies.database.downloadBackup(companyId, backup.id)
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

  return (
    <div className="mt-3 grid gap-3 rounded-md border p-3">
      <div className="flex flex-wrap items-center justify-between gap-2">
        <div>
          <h4 className="text-sm font-semibold text-foreground">Database backup and restore</h4>
          <p className="mt-0.5 text-xs text-muted-foreground">
            Save a snapshot of this company database. Restore replaces current company data.
          </p>
        </div>
        <Button
          type="button"
          size="sm"
          disabled={createMutation.isPending}
          onClick={() => {
            setError('')
            setMessage('')
            createMutation.mutate()
          }}
        >
          {createMutation.isPending ? 'Backing up...' : 'Create backup'}
        </Button>
      </div>

      {backupsQuery.isPending ? (
        <p className="text-xs text-muted-foreground">Loading backups…</p>
      ) : backupsQuery.isError ? (
        <p className="text-xs text-destructive">
          {getApiErrorMessage(backupsQuery.error, 'Could not load backups')}
        </p>
      ) : (backupsQuery.data ?? []).length === 0 ? (
        <p className="text-xs text-muted-foreground">No backups yet for this company.</p>
      ) : (
        <div className="grid gap-2">
          {(backupsQuery.data ?? []).map((backup) => (
            <div
              key={backup.id}
              className="flex flex-wrap items-center justify-between gap-2 rounded-md border bg-muted/30 px-3 py-2 text-xs"
            >
              <div className="grid gap-0.5">
                <span className="font-medium text-foreground">
                  {new Date(backup.createdAt).toLocaleString()}
                </span>
                <span className="text-muted-foreground">
                  {formatSize(backup.size)} · {backup.tableCount} tables · {backup.rowCount} rows
                </span>
              </div>
              <div className="flex flex-wrap items-center gap-2">
                <Button type="button" size="sm" variant="outline" onClick={() => handleDownload(backup)}>
                  Download
                </Button>
                <Button
                  type="button"
                  size="sm"
                  variant="destructive"
                  disabled={restoreMutation.isPending}
                  onClick={() => {
                    if (!window.confirm('Restore this backup? Current company database data will be replaced.')) return
                    setError('')
                    setMessage('')
                    restoreMutation.mutate(backup.id)
                  }}
                >
                  {restoreMutation.isPending ? 'Restoring...' : 'Restore'}
                </Button>
              </div>
            </div>
          ))}
        </div>
      )}

      {error && <p className="text-xs text-destructive">{error}</p>}
      {message && <p className="text-xs text-emerald-600 dark:text-emerald-400">{message}</p>}
    </div>
  )
}
