import { useState } from 'react'
import { useForm } from '@tanstack/react-form'
import { useMutation } from '@tanstack/react-query'
import { API } from '@aipt/shared'
import { changePasswordSchema, type ChangePasswordValues } from '@/features/auth/auth-schema'
import { getApiErrorMessage } from '@aipt/shared/lib/api-error'
import { Button } from '@aipt/shared/components/ui/button'
import { Field, FieldError, FieldGroup, FieldLabel } from '@aipt/shared/components/ui/field'
import { Input } from '@aipt/shared/components/ui/input'

export function SecurityPanel() {
  const [error, setError] = useState('')
  const [message, setMessage] = useState('')

  const changePasswordMutation = useMutation({
    mutationFn: (values: ChangePasswordValues) =>
      API.auth.changePassword({
        current_password: values.currentPassword,
        new_password: values.newPassword,
        new_password_confirmation: values.newPasswordConfirmation,
      }),
  })

  const passwordForm = useForm({
    defaultValues: {
      currentPassword: '',
      newPassword: '',
      newPasswordConfirmation: '',
    } as ChangePasswordValues,
    validators: {
      onChange: changePasswordSchema,
      onSubmit: changePasswordSchema,
    },
    onSubmit: async ({ value }) => {
      setError('')
      setMessage('')
      try {
        await changePasswordMutation.mutateAsync(value)
        passwordForm.reset()
        setMessage('Password changed successfully.')
      } catch (err) {
        setError(getApiErrorMessage(err, 'Could not change password'))
      }
    },
  })

  return (
    <section id="security" className="scroll-mt-24 rounded-xl border bg-background p-5">
      <div className="mb-4">
        <h2 className="text-base font-semibold text-foreground">Security</h2>
        <p className="mt-1 text-sm text-muted-foreground">
          Change the password for your signed-in account.
        </p>
      </div>

      <form
        className="max-w-md"
        onSubmit={(e) => {
          e.preventDefault()
          e.stopPropagation()
          passwordForm.handleSubmit()
        }}
      >
        <FieldGroup>
          <passwordForm.Field name="currentPassword">
            {(field) => (
              <Field data-invalid={field.state.meta.errors.length > 0}>
                <FieldLabel htmlFor="current-password">Current password</FieldLabel>
                <Input
                  id="current-password"
                  type="password"
                  autoComplete="current-password"
                  value={field.state.value}
                  onBlur={field.handleBlur}
                  onChange={(e) => field.handleChange(e.target.value)}
                  aria-invalid={field.state.meta.errors.length > 0}
                />
                <FieldError errors={field.state.meta.errors} />
              </Field>
            )}
          </passwordForm.Field>

          <passwordForm.Field name="newPassword">
            {(field) => (
              <Field data-invalid={field.state.meta.errors.length > 0}>
                <FieldLabel htmlFor="new-password">New password</FieldLabel>
                <Input
                  id="new-password"
                  type="password"
                  autoComplete="new-password"
                  value={field.state.value}
                  onBlur={field.handleBlur}
                  onChange={(e) => field.handleChange(e.target.value)}
                  aria-invalid={field.state.meta.errors.length > 0}
                />
                <FieldError errors={field.state.meta.errors} />
              </Field>
            )}
          </passwordForm.Field>

          <passwordForm.Field name="newPasswordConfirmation">
            {(field) => (
              <Field data-invalid={field.state.meta.errors.length > 0}>
                <FieldLabel htmlFor="new-password-confirmation">Confirm new password</FieldLabel>
                <Input
                  id="new-password-confirmation"
                  type="password"
                  autoComplete="new-password"
                  value={field.state.value}
                  onBlur={field.handleBlur}
                  onChange={(e) => field.handleChange(e.target.value)}
                  aria-invalid={field.state.meta.errors.length > 0}
                />
                <FieldError errors={field.state.meta.errors} />
              </Field>
            )}
          </passwordForm.Field>

          {error && <p className="text-sm text-destructive">{error}</p>}
          {message && <p className="text-sm text-green-700">{message}</p>}

          <passwordForm.Subscribe selector={(state) => [state.canSubmit, state.isSubmitting] as const}>
            {([canSubmit, isSubmitting]) => (
              <div>
                <Button type="submit" disabled={!canSubmit || isSubmitting}>
                  {isSubmitting ? 'Saving...' : 'Change Password'}
                </Button>
              </div>
            )}
          </passwordForm.Subscribe>
        </FieldGroup>
      </form>
    </section>
  )
}
