import { useEffect, useState } from 'react'
import { useMutation, useQueryClient } from '@tanstack/react-query'
import { API } from '@aipt/shared'
import { useAuth } from '@/features/auth/auth-context'
import { getApiErrorMessage } from '@aipt/shared/lib/api-error'
import { Button } from '@aipt/shared/components/ui/button'
import { Field, FieldLabel } from '@aipt/shared/components/ui/field'
import { Input } from '@aipt/shared/components/ui/input'

export function DomainsPanel() {
  const { tenant } = useAuth()
  const queryClient = useQueryClient()
  const [tenantDomainInput, setTenantDomainInput] = useState(tenant?.domain ?? '')
  const [tenantDomainError, setTenantDomainError] = useState('')
  const [tenantDomainMessage, setTenantDomainMessage] = useState('')

  const saveTenantDomainMutation = useMutation({
    mutationFn: (domain: string) => API.tenant.domain.update({ domain }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['tenant-auth', 'me'] })
      setTenantDomainError('')
      setTenantDomainMessage('Tenant domain saved.')
    },
    onError: (err) => {
      setTenantDomainMessage('')
      setTenantDomainError(getApiErrorMessage(err, 'Could not save tenant domain'))
    },
  })

  useEffect(() => {
    if (tenant?.domain) setTenantDomainInput(tenant.domain)
  }, [tenant?.domain])

  return (
    <section id="domains" className="scroll-mt-24 rounded-xl border bg-background p-5">
      <div className="mb-4">
        <h2 className="text-base font-semibold text-foreground">Domains</h2>
        <p className="mt-1 text-sm text-muted-foreground">
          Set the tenant domain here. Company domains are configured from each
          company's Configure panel.
        </p>
      </div>

      <div className="rounded-lg border bg-muted/30 p-4">
        <h3 className="text-sm font-semibold text-foreground">Tenant domain</h3>
        <p className="mt-1 text-xs text-muted-foreground">
          Set the domain for this tenant. Company domains must be subdomains of it.
        </p>
        <form
          className="mt-3 flex flex-wrap items-start gap-2"
          onSubmit={(e) => {
            e.preventDefault()
            setTenantDomainError('')
            setTenantDomainMessage('')
            saveTenantDomainMutation.mutate(tenantDomainInput.trim().toLowerCase())
          }}
        >
          <Field className="min-w-[240px] flex-1">
            <FieldLabel htmlFor="tenant-domain-value">Tenant domain</FieldLabel>
            <Input
              id="tenant-domain-value"
              placeholder="example.com"
              value={tenantDomainInput}
              onChange={(e) => setTenantDomainInput(e.target.value.toLowerCase())}
            />
          </Field>
          <div className="self-end">
            <Button type="submit" disabled={saveTenantDomainMutation.isPending}>
              {saveTenantDomainMutation.isPending ? 'Saving...' : 'Save Tenant Domain'}
            </Button>
          </div>
        </form>
        {tenantDomainError && (
          <p className="mt-2 text-sm text-destructive">{tenantDomainError}</p>
        )}
        {tenantDomainMessage && (
          <p className="mt-2 text-sm text-green-700">{tenantDomainMessage}</p>
        )}
      </div>
    </section>
  )
}
