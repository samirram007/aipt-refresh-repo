interface EmptyStateProps {
  title: string
  description?: string
  action?: React.ReactNode
}

export function EmptyState({ title, description, action }: EmptyStateProps) {
  return (
    <div className="px-4 py-12 text-center text-muted-foreground">
      <div className="mb-4 text-5xl">📭</div>
      <h2 className="mb-2 text-lg font-semibold text-foreground">{title}</h2>
      {description && (
        <p className="mx-auto mb-6 max-w-md text-sm">{description}</p>
      )}
      {action && <div>{action}</div>}
    </div>
  )
}
