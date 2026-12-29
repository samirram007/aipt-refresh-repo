import * as React from 'react'
import { cn } from '@/features/lib/utils'
import { Label } from '@/features/ui/label'

function FieldGroup({ className, ...props }: React.ComponentProps<'div'>) {
  return <div data-slot="field-group" className={cn('grid w-full gap-4', className)} {...props} />
}

function Field({ className, ...props }: React.ComponentProps<'div'>) {
  return (
    <div
      role="group"
      data-slot="field"
      className={cn('group/field grid w-full gap-1.5', className)}
      {...props}
    />
  )
}

function FieldLabel({ className, ...props }: React.ComponentProps<typeof Label>) {
  return (
    <Label
      data-slot="field-label"
      className={cn('group-data-[invalid=true]/field:text-destructive', className)}
      {...props}
    />
  )
}

function FieldDescription({ className, ...props }: React.ComponentProps<'p'>) {
  return (
    <p
      data-slot="field-description"
      className={cn('text-xs text-muted-foreground', className)}
      {...props}
    />
  )
}

function fieldErrorMessage(error: unknown): string {
  if (typeof error === 'string') return error
  if (error && typeof error === 'object' && 'message' in error) {
    return String((error as { message?: unknown }).message ?? '')
  }
  return ''
}

function FieldError({ className, errors, children }: { className?: string; errors?: unknown[]; children?: React.ReactNode }) {
  if (!errors?.length && !children) return null

  const message = children ?? errors?.map(fieldErrorMessage).filter(Boolean).join(', ')

  if (!message) return null

  return (
    <p
      role="alert"
      data-slot="field-error"
      className={cn('text-xs text-destructive', className)}
    >
      {message}
    </p>
  )
}

export { Field, FieldGroup, FieldLabel, FieldDescription, FieldError }
