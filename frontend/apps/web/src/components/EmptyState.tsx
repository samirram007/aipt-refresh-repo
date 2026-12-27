interface EmptyStateProps {
  title: string;
  description?: string;
  action?: React.ReactNode;
}

export function EmptyState({ title, description, action }: EmptyStateProps) {
  return (
    <div style={{ padding: '3rem 1rem', textAlign: 'center', color: '#6b7280' }}>
      <div style={{ fontSize: '3rem', marginBottom: '1rem' }}>📭</div>
      <h2 style={{ margin: '0 0 0.5rem', color: '#111827' }}>{title}</h2>
      {description && <p style={{ margin: '0 0 1.5rem', maxWidth: '400px', marginLeft: 'auto', marginRight: 'auto' }}>{description}</p>}
      {action && <div>{action}</div>}
    </div>
  );
}
