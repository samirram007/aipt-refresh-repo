import { useEffect, useState } from 'react'
import { useMutation, useQueryClient } from '@tanstack/react-query'
import { API } from '@aipt/shared'
import type { Company, CurrencyOption } from '@/features/auth/auth-schema'
import {
  companyModulesQueryKey,
  tenantCompaniesQueryKey,
  useCompanyModules,
} from '@/features/companies/company-queries'
import { getApiErrorMessage } from '@aipt/shared/lib/api-error'
import { Button } from '@aipt/shared/components/ui/button'
import { Field, FieldLabel } from '@aipt/shared/components/ui/field'
import { Input } from '@aipt/shared/components/ui/input'
import { DatabaseBackupPanel } from './database-backup-panel'

interface CompanyConfigPanelProps {
  company: Company
  currencyOptions: CurrencyOption[]
  tenantDomain: string | null
}

export function CompanyConfigPanel({
  company,
  currencyOptions,
  tenantDomain,
}: CompanyConfigPanelProps) {
  const queryClient = useQueryClient()
  const [name, setName] = useState(company.name)
  const [code, setCode] = useState(company.code)
  const [currency, setCurrency] = useState(company.currency ?? currencyOptions[0]?.code ?? 'USD')
  const [isActive, setIsActive] = useState(company.isActive)
  const [domain, setDomain] = useState(company.domain ?? '')
  const now = new Date()
  const currentMonth = now.getMonth() + 1
  const currentYear = now.getFullYear()
  const defaultFiscalStartYear = currentMonth >= 4 ? currentYear : currentYear - 1
  const [databaseName, setDatabaseName] = useState(
    company.suggestedDatabaseName ?? '',
  )
  const [startDate, setStartDate] = useState(
    `${defaultFiscalStartYear}-04-01`,
  )
  const [endDate, setEndDate] = useState(
    `${defaultFiscalStartYear + 1}-03-31`,
  )
  const [fiscalYear, setFiscalYear] = useState(
    `${defaultFiscalStartYear}-${defaultFiscalStartYear + 1}`,
  )
  const [createFiscalYear, setCreateFiscalYear] = useState(true)
  const [editingDatabase, setEditingDatabase] = useState(false)
  const [timezone, setTimezone] = useState(
    company.timezone ??
      company.databaseTimezone ??
      Intl.DateTimeFormat().resolvedOptions().timeZone ??
      'Asia/Kolkata',
  )
  const [error, setError] = useState('')
  const [message, setMessage] = useState('')

  const modulesQuery = useCompanyModules(company.id, true)

  function updateFiscalDates(nextStartDate: string, nextEndDate: string) {
    setStartDate(nextStartDate)
    setEndDate(nextEndDate)
    const startYear = nextStartDate.slice(0, 4)
    const endYear = nextEndDate.slice(0, 4)
    if (/^\d{4}$/.test(startYear) && /^\d{4}$/.test(endYear)) {
      setFiscalYear(startYear === endYear ? startYear : `${startYear}-${endYear}`)
    }
  }

  useEffect(() => {
    setName(company.name)
    setCode(company.code)
    setCurrency(company.currency ?? currencyOptions[0]?.code ?? 'USD')
    setIsActive(company.isActive)
    setDomain(company.domain ?? '')
    setDatabaseName(company.suggestedDatabaseName ?? '')
    setTimezone(
      company.timezone ??
        company.databaseTimezone ??
        Intl.DateTimeFormat().resolvedOptions().timeZone ??
        'Asia/Kolkata',
    )
    setEditingDatabase(false)
  }, [company.id, company.name, company.code, company.currency, company.isActive, company.domain, company.suggestedDatabaseName, company.timezone, company.databaseTimezone, currencyOptions])

  const updateCompanyMutation = useMutation({
    mutationFn: () =>
      API.tenant.companies.update(company.id, {
        name: name.trim(),
        code: code.trim().toUpperCase(),
        currency: currency.trim().toUpperCase(),
        isActive,
        domain: domain.trim() ? domain.trim().toLowerCase() : null,
      }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: tenantCompaniesQueryKey })
      setError('')
      setMessage('Company settings saved.')
    },
    onError: (err) => {
      setMessage('')
      setError(getApiErrorMessage(err, 'Could not update company'))
    },
  })

  const startDatabaseMutation = useMutation({
    mutationFn: () =>
      API.tenant.companies.database.start(company.id, {
        databaseName: databaseName.trim().toLowerCase() || undefined,
        fiscalYear: createFiscalYear
          ? Number(startDate.slice(0, 4)) || currentYear
          : undefined,
        fiscalYearName: createFiscalYear ? fiscalYear.trim() || undefined : undefined,
        startDate: createFiscalYear ? startDate : undefined,
        endDate: createFiscalYear ? endDate : undefined,
        createFiscalYear,
        timezone: timezone.trim() || undefined,
      }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: tenantCompaniesQueryKey })
      setError('')
      setMessage('Company database started.')
    },
    onError: (err) => {
      setMessage('')
      setError(getApiErrorMessage(err, 'Could not start company database'))
    },
  })

  const updateDatabaseMutation = useMutation({
    mutationFn: () =>
      API.tenant.companies.database.update(company.id, {
        databaseName: databaseName.trim().toLowerCase() || undefined,
        timezone: timezone.trim() || undefined,
      }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: tenantCompaniesQueryKey })
      setEditingDatabase(false)
      setError('')
      setMessage('Company database options updated.')
    },
    onError: (err) => {
      setMessage('')
      setError(getApiErrorMessage(err, 'Could not update company database'))
    },
  })

  const removeDatabaseMutation = useMutation({
    mutationFn: () => API.tenant.companies.database.remove(company.id),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: tenantCompaniesQueryKey })
      setError('')
      setMessage('Company database removed.')
    },
    onError: (err) => {
      setMessage('')
      setError(getApiErrorMessage(err, 'Could not remove company database'))
    },
  })

  const deleteCompanyMutation = useMutation({
    mutationFn: () => API.tenant.companies.remove(company.id),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: tenantCompaniesQueryKey })
      setError('')
      setMessage('Company deleted.')
    },
    onError: (err) => {
      setMessage('')
      setError(getApiErrorMessage(err, 'Could not delete company'))
    },
  })

  const updateModuleMutation = useMutation({
    mutationFn: ({ module, enabled }: { module: string; enabled: boolean }) =>
      API.tenant.companies.modules.update(company.id, module, enabled),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: companyModulesQueryKey(company.id) })
      setError('')
      setMessage('Company module updated.')
    },
    onError: (err) => {
      setMessage('')
      setError(getApiErrorMessage(err, 'Could not update company module'))
    },
  })

  return (
    <div className="grid gap-5 rounded-lg border bg-background p-4">
      <div>
        <h3 className="text-sm font-semibold text-foreground">Company settings</h3>
        <p className="mt-1 text-xs text-muted-foreground">
          Change the company details, domain, status, and currency.
        </p>

        <form
          className="mt-3 grid gap-3 sm:grid-cols-2"
          onSubmit={(e) => {
            e.preventDefault()
            setError('')
            setMessage('')
            updateCompanyMutation.mutate()
          }}
        >
          <Field>
            <FieldLabel htmlFor={`config-name-${company.id}`}>Company name</FieldLabel>
            <Input
              id={`config-name-${company.id}`}
              value={name}
              onChange={(e) => setName(e.target.value)}
            />
          </Field>

          <Field>
            <FieldLabel htmlFor={`config-code-${company.id}`}>Code</FieldLabel>
            <Input
              id={`config-code-${company.id}`}
              maxLength={20}
              value={code}
              onChange={(e) => setCode(e.target.value.toUpperCase())}
            />
          </Field>

          <Field>
            <FieldLabel htmlFor={`config-currency-${company.id}`}>Currency</FieldLabel>
            <select
              id={`config-currency-${company.id}`}
              className="h-8 w-full rounded-lg border border-input bg-transparent px-2.5 py-1 text-sm outline-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50"
              value={currency}
              onChange={(e) => setCurrency(e.target.value)}
            >
              {currencyOptions.map((option) => (
                <option key={option.code} value={option.code}>
                  {option.code} - {option.name}
                </option>
              ))}
            </select>
          </Field>

          <Field>
            <FieldLabel htmlFor={`config-domain-${company.id}`}>Company domain</FieldLabel>
            <Input
              id={`config-domain-${company.id}`}
              placeholder={tenantDomain ? `erp.${tenantDomain}` : 'erp.example.com'}
              value={domain}
              onChange={(e) => setDomain(e.target.value.toLowerCase())}
            />
          </Field>

          <label className="flex items-center gap-2 text-sm text-foreground sm:col-span-2">
            <input
              type="checkbox"
              checked={isActive}
              onChange={(e) => setIsActive(e.target.checked)}
            />
            Active company
          </label>

          <div className="sm:col-span-2">
            <Button type="submit" size="sm" disabled={updateCompanyMutation.isPending}>
              {updateCompanyMutation.isPending ? 'Saving...' : 'Save company settings'}
            </Button>
          </div>
        </form>
      </div>

      <div className="border-t pt-4">
        <h3 className="text-sm font-semibold text-foreground">Company database</h3>
        <p className="mt-1 text-xs text-muted-foreground">
          Start or edit the separate database and options for this company.
        </p>

        {company.databaseName && <DatabaseBackupPanel companyId={company.id} />}

        {company.databaseName ? (
          <div className="mt-3 grid gap-3">
            <div className="flex flex-wrap items-center justify-between gap-3 rounded-md border bg-muted/30 px-3 py-2 text-sm">
              <span>
                Current database: <strong>{company.databaseName}</strong>
                {company.timezone || company.databaseTimezone ? (
                  <span className="text-muted-foreground">
                    {' '}
                    · Timezone: {company.timezone || company.databaseTimezone}
                  </span>
                ) : null}
              </span>
              <div className="flex flex-wrap items-center gap-2">
                <Button
                  type="button"
                  size="sm"
                  variant="outline"
                  onClick={() => setEditingDatabase((current) => !current)}
                >
                  {editingDatabase ? 'Cancel' : 'Edit Configuration'}
                </Button>
                <Button
                  type="button"
                  size="sm"
                  variant="destructive"
                  disabled={removeDatabaseMutation.isPending}
                  onClick={() => {
                    if (!window.confirm('Remove this company database and its data?')) return
                    removeDatabaseMutation.mutate()
                  }}
                >
                  {removeDatabaseMutation.isPending ? 'Removing...' : 'Remove Database'}
                </Button>
              </div>
            </div>

            {editingDatabase && (
              <form
                className="grid gap-3 rounded-md border p-3 sm:grid-cols-2"
                onSubmit={(e) => {
                  e.preventDefault()
                  setError('')
                  setMessage('')
                  updateDatabaseMutation.mutate()
                }}
              >
                <Field>
                  <FieldLabel htmlFor={`config-edit-db-name-${company.id}`}>
                    Database name
                  </FieldLabel>
                  <Input
                    id={`config-edit-db-name-${company.id}`}
                    value={databaseName}
                    onChange={(e) => setDatabaseName(e.target.value.toLowerCase())}
                  />
                  <p className="text-xs text-muted-foreground">
                    Renames the database. Must be unique across all companies.
                  </p>
                </Field>

                <Field>
                  <FieldLabel htmlFor={`config-edit-db-tz-${company.id}`}>
                    Timezone
                  </FieldLabel>
                  <Input
                    id={`config-edit-db-tz-${company.id}`}
                    value={timezone}
                    onChange={(e) => setTimezone(e.target.value)}
                  />
                </Field>

                <div className="sm:col-span-2">
                  <Button type="submit" size="sm" disabled={updateDatabaseMutation.isPending}>
                    {updateDatabaseMutation.isPending ? 'Saving...' : 'Save Database Options'}
                  </Button>
                </div>
              </form>
            )}
          </div>
        ) : (
          <form
            className="mt-3 grid gap-3 sm:grid-cols-2"
            onSubmit={(e) => {
              e.preventDefault()
              setError('')
              setMessage('')
              startDatabaseMutation.mutate()
            }}
          >
            <Field>
              <FieldLabel htmlFor={`config-db-name-${company.id}`}>
                Database name
              </FieldLabel>
              <Input
                id={`config-db-name-${company.id}`}
                value={databaseName}
                onChange={(e) => setDatabaseName(e.target.value.toLowerCase())}
              />
              <p className="text-xs text-muted-foreground">
                Must be unique across all companies.
              </p>
            </Field>

            <Field>
              <FieldLabel htmlFor={`config-db-tz-${company.id}`}>
                Timezone
              </FieldLabel>
              <Input
                id={`config-db-tz-${company.id}`}
                value={timezone}
                onChange={(e) => setTimezone(e.target.value)}
              />
            </Field>

            <label className="flex items-center gap-2 text-sm text-foreground sm:col-span-2">
              <input
                type="checkbox"
                checked={createFiscalYear}
                onChange={(e) => setCreateFiscalYear(e.target.checked)}
              />
              Create fiscal year at start
            </label>

            <Field>
              <FieldLabel htmlFor={`config-db-year-${company.id}`}>
                Fiscal year
              </FieldLabel>
              <Input
                id={`config-db-year-${company.id}`}
                disabled={!createFiscalYear}
                value={fiscalYear}
                onChange={(e) => setFiscalYear(e.target.value)}
              />
              <p className="text-xs text-muted-foreground">
                Generated from start and end date. You can edit it.
              </p>
            </Field>

            <Field>
              <FieldLabel htmlFor={`config-db-start-${company.id}`}>
                Start date
              </FieldLabel>
              <Input
                id={`config-db-start-${company.id}`}
                type="date"
                disabled={!createFiscalYear}
                value={startDate}
                onChange={(e) => updateFiscalDates(e.target.value, endDate)}
              />
            </Field>

            <Field>
              <FieldLabel htmlFor={`config-db-end-${company.id}`}>
                End date
              </FieldLabel>
              <Input
                id={`config-db-end-${company.id}`}
                type="date"
                disabled={!createFiscalYear}
                value={endDate}
                onChange={(e) => updateFiscalDates(startDate, e.target.value)}
              />
            </Field>

            <div className="sm:col-span-2">
              <Button type="submit" size="sm" disabled={startDatabaseMutation.isPending}>
                {startDatabaseMutation.isPending
                  ? 'Starting...'
                  : 'Configure & Start Database'}
              </Button>
            </div>
          </form>
        )}
      </div>

      <div className="border-t pt-4">
        <h3 className="text-sm font-semibold text-foreground">Company modules</h3>
        <p className="mt-1 text-xs text-muted-foreground">
          Select which modules are enabled for this company.
        </p>

        {modulesQuery.isPending ? (
          <p className="mt-3 text-sm text-muted-foreground">Loading modules…</p>
        ) : modulesQuery.isError ? (
          <p className="mt-3 text-sm text-destructive">
            {getApiErrorMessage(modulesQuery.error, 'Could not load company modules')}
          </p>
        ) : (modulesQuery.data ?? []).length === 0 ? (
          <p className="mt-3 text-sm text-muted-foreground">No modules found.</p>
        ) : (
          <div className="mt-3 grid gap-2">
            {(modulesQuery.data ?? []).map((module) => (
              <label
                key={module.key}
                className="flex items-center justify-between gap-3 rounded-md border bg-muted/30 px-3 py-2 text-sm"
              >
                <span className="flex flex-col">
                  <span className="font-medium text-foreground">{module.label}</span>
                  <span className="text-xs text-muted-foreground">
                    {module.key}
                    {module.tenantEnabled === false ? ' · disabled for tenant' : ''}
                  </span>
                </span>
                <input
                  type="checkbox"
                  checked={module.enabled}
                  disabled={updateModuleMutation.isPending}
                  onChange={(e) =>
                    updateModuleMutation.mutate({
                      module: module.key,
                      enabled: e.target.checked,
                    })
                  }
                />
              </label>
            ))}
          </div>
        )}
      </div>

      <div className="border-t pt-4">
        <h3 className="text-sm font-semibold text-destructive">Danger zone</h3>
        <p className="mt-1 text-xs text-muted-foreground">
          Delete this company and its database. You can recover the company later from the deleted list.
        </p>
        <Button
          type="button"
          size="sm"
          variant="destructive"
          className="mt-3"
          disabled={deleteCompanyMutation.isPending}
          onClick={() => {
            if (!window.confirm('Delete this company and its database?')) return
            deleteCompanyMutation.mutate()
          }}
        >
          {deleteCompanyMutation.isPending ? 'Deleting...' : 'Delete Company'}
        </Button>
      </div>

      {error && <p className="text-sm text-destructive">{error}</p>}
      {message && <p className="text-sm text-green-700">{message}</p>}
    </div>
  )
}
