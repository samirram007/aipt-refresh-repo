import { useState } from 'react'
import { useForm } from '@tanstack/react-form'
import { useMutation, useQueryClient } from '@tanstack/react-query'
import { API } from '@aipt/shared'
import {
  addModuleSchema,
  type AddModuleValues,
  type TenantModule,
} from '@/features/auth/auth-schema'
import { tenantModulesQueryKey, useTenantModules } from '@/features/companies/company-queries'
import { getApiErrorMessage } from '@aipt/shared/lib/api-error'
import { Button } from '@aipt/shared/components/ui/button'
import { Field, FieldError, FieldLabel } from '@aipt/shared/components/ui/field'
import { Input } from '@aipt/shared/components/ui/input'

interface ModuleMutationVariables {
  module: string
  enabled: boolean
}

export function ModulesPanel() {
  const queryClient = useQueryClient()
  const [error, setError] = useState('')
  const [message, setMessage] = useState('')

  const modulesQuery = useTenantModules(true)
  const modules: TenantModule[] = modulesQuery.data ?? []

  const updateModuleMutation = useMutation({
    mutationFn: ({ module, enabled }: ModuleMutationVariables) =>
      API.tenant.modules.update(module, enabled),
    onSuccess: (response, variables) => {
      queryClient.invalidateQueries({ queryKey: tenantModulesQueryKey })
      setError('')
      setMessage(
        variables.enabled
          ? `Module "${variables.module}" enabled.`
          : `Module "${variables.module}" disabled.`
      )
      void response
    },
    onError: (err, variables) => {
      setMessage('')
      setError(
        getApiErrorMessage(err, `Could not update module "${variables.module}"`)
      )
    },
  })

  const addModuleForm = useForm({
    defaultValues: { key: '' } as AddModuleValues,
    validators: {
      onChange: addModuleSchema,
      onSubmit: addModuleSchema,
    },
    onSubmit: async ({ value }) => {
      setError('')
      setMessage('')
      const key = value.key.trim().toLowerCase()
      await updateModuleMutation
        .mutateAsync({ module: key, enabled: true })
        .then(() => addModuleForm.reset())
        .catch(() => {})
    },
  })

  function handleToggle(module: TenantModule) {
    setError('')
    setMessage('')
    updateModuleMutation.mutate({ module: module.key, enabled: !module.enabled })
  }

  return (
    <section id="modules" className="scroll-mt-24 rounded-xl border bg-background p-5">
      <div className="mb-4">
        <h2 className="text-base font-semibold text-foreground">Modules</h2>
        <p className="mt-1 text-sm text-muted-foreground">
          Enable or disable modules for your tenant and all of its companies. Add a new
          module key to activate another module.
        </p>
      </div>

      {modulesQuery.isError && (
        <div className="mb-3 grid gap-2">
          <p className="text-sm text-destructive">
            {getApiErrorMessage(modulesQuery.error, 'Could not load modules')}
          </p>
          <div>
            <Button type="button" size="sm" variant="outline" onClick={() => modulesQuery.refetch()}>
              Retry
            </Button>
          </div>
        </div>
      )}

      {modulesQuery.isPending ? (
        <p className="text-sm text-muted-foreground">Loading modules…</p>
      ) : (
        <div className="mb-4 grid gap-2">
          {modules.map((module) => (
            <div
              key={module.key}
              className="flex flex-wrap items-center justify-between gap-3 rounded-lg border bg-muted/30 px-3 py-2.5 text-sm"
            >
              <div className="grid gap-0.5">
                <span className="font-medium text-foreground">{module.label}</span>
                <span className="text-xs text-muted-foreground">
                  {module.key}
                  {module.default ? ' · default' : ''}
                </span>
              </div>
              <div className="flex items-center gap-2">
                <span
                  className={
                    module.enabled
                      ? 'text-xs font-medium text-green-700'
                      : 'text-xs font-medium text-muted-foreground'
                  }
                >
                  {module.enabled ? 'Enabled' : 'Disabled'}
                </span>
                <Button
                  type="button"
                  size="sm"
                  variant={module.enabled ? 'outline' : 'default'}
                  disabled={updateModuleMutation.isPending}
                  onClick={() => handleToggle(module)}
                >
                  {module.enabled ? 'Disable' : 'Enable'}
                </Button>
              </div>
            </div>
          ))}
        </div>
      )}

      <div className="border-t pt-4">
        <h3 className="mb-3 text-sm font-semibold text-foreground">Add module</h3>
        <form
          className="flex flex-wrap items-start gap-2"
          onSubmit={(e) => {
            e.preventDefault()
            e.stopPropagation()
            addModuleForm.handleSubmit()
          }}
        >
          <addModuleForm.Field name="key">
            {(field) => (
              <Field className="min-w-[220px] flex-1" data-invalid={field.state.meta.errors.length > 0}>
                <FieldLabel htmlFor="module-key">Module key</FieldLabel>
                <Input
                  id="module-key"
                  placeholder="e.g. inventory"
                  value={field.state.value}
                  onBlur={field.handleBlur}
                  onChange={(e) => field.handleChange(e.target.value.toLowerCase())}
                  aria-invalid={field.state.meta.errors.length > 0}
                />
                <FieldError errors={field.state.meta.errors} />
              </Field>
            )}
          </addModuleForm.Field>
          <addModuleForm.Subscribe selector={(state) => [state.canSubmit, state.isSubmitting] as const}>
            {([canSubmit, isSubmitting]) => (
              <div className="self-end">
                <Button type="submit" disabled={!canSubmit || isSubmitting}>
                  {isSubmitting ? 'Adding...' : 'Add Module'}
                </Button>
              </div>
            )}
          </addModuleForm.Subscribe>
        </form>
      </div>

      {error && <p className="mt-2 text-sm text-destructive">{error}</p>}
      {message && <p className="mt-2 text-sm text-green-700">{message}</p>}
    </section>
  )
}
