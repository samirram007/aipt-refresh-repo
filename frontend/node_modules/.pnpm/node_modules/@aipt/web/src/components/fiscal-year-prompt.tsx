import { useState } from 'react'
import { useQuery } from '@tanstack/react-query'
import { API } from '@aipt/shared'
import { erpApi } from '../features/erp/client'

interface FiscalYearPromptProps {
  companyName?: string | null
  onSelected: () => void
}

export function FiscalYearPrompt({ companyName, onSelected }: FiscalYearPromptProps) {
  const [fiscalYearId, setFiscalYearId] = useState('')
  const [error, setError] = useState('')
  const [saving, setSaving] = useState(false)

  const fiscalYearsQuery = useQuery({
    queryKey: ['fiscal-year-prompt'],
    queryFn: () => erpApi.fiscalYears.list(),
    retry: 1,
  })

  const fiscalYears = fiscalYearsQuery.data ?? []

  async function handleSubmit(event: React.FormEvent) {
    event.preventDefault()
    if (!fiscalYearId) return

    setError('')
    setSaving(true)

    try {
      await API.userFiscalYears.create({ fiscal_year_id: fiscalYearId })
      onSelected()
    } catch (err: any) {
      const data = err?.response?.data
      const validationError = data?.errors ? Object.values(data.errors).flat()[0] : undefined
      setError(String(validationError ?? data?.message ?? err?.message ?? 'Could not save the fiscal year.'))
    } finally {
      setSaving(false)
    }
  }

  return (
    <div
      className="admin-shell fixed inset-0 z-[100] flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
      role="dialog"
      aria-modal="true"
      aria-labelledby="fiscal-year-title"
    >
      <div className="w-full max-w-md rounded-xl border border-border bg-card p-6 text-card-foreground shadow-2xl">
        <p className="text-xs font-semibold uppercase tracking-wider text-primary">Fiscal year required</p>
        <h2 id="fiscal-year-title" className="mt-2 text-xl font-semibold text-foreground">
          Select a fiscal year
        </h2>
        <p className="mt-2 text-sm text-muted-foreground">
          Choose the fiscal year for {companyName ?? 'your company'}. You must select one before you continue.
        </p>

        {fiscalYearsQuery.isLoading && (
          <p className="mt-5 text-sm text-muted-foreground">Loading fiscal years…</p>
        )}

        {fiscalYearsQuery.error && (
          <div className="mt-5 rounded-lg border border-destructive/40 bg-destructive/10 p-3 text-sm text-destructive">
            <p>Could not load fiscal years.</p>
            <button
              type="button"
              className="mt-2 font-medium underline underline-offset-2"
              onClick={() => fiscalYearsQuery.refetch()}
            >
              Try again
            </button>
          </div>
        )}

        {!fiscalYearsQuery.isLoading && !fiscalYearsQuery.error && fiscalYears.length === 0 && (
          <p className="mt-5 rounded-lg border border-border bg-background/60 p-3 text-sm text-muted-foreground">
            No fiscal years are available for this company. Ask your administrator to add one.
          </p>
        )}

        {fiscalYears.length > 0 && (
          <form className="mt-5" onSubmit={handleSubmit}>
            <label htmlFor="fiscal-year" className="text-sm font-medium text-foreground">
              Fiscal year
            </label>
            <select
              id="fiscal-year"
              value={fiscalYearId}
              onChange={(event) => setFiscalYearId(event.target.value)}
              className="mt-2 w-full rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground outline-none focus:border-ring"
              required
            >
              <option value="">Select a fiscal year</option>
              {fiscalYears.map((fiscalYear) => (
                <option key={String(fiscalYear.id)} value={String(fiscalYear.id)}>
                  {String(fiscalYear.name ?? fiscalYear.id)}
                </option>
              ))}
            </select>

            {error && (
              <p role="alert" className="mt-3 text-sm text-destructive">
                {error}
              </p>
            )}

            <button
              type="submit"
              disabled={!fiscalYearId || saving}
              className="mt-4 w-full rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90 disabled:cursor-not-allowed disabled:opacity-50"
            >
              {saving ? 'Saving…' : 'Continue'}
            </button>
          </form>
        )}
      </div>
    </div>
  )
}
