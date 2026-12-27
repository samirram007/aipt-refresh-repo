type StatusColor = 'default' | 'success' | 'warning' | 'danger' | 'info' | 'primary';

const COLOR_MAP: Record<string, { bg: string; fg: string }> = {
  default: { bg: '#f3f4f6', fg: '#4b5563' },
  success: { bg: '#dcfce7', fg: '#166534' },
  warning: { bg: '#fef9c3', fg: '#713f12' },
  danger: { bg: '#fee2e2', fg: '#991b1b' },
  info: { bg: '#dbeafe', fg: '#1d4ed8' },
  primary: { bg: '#e0e7ff', fg: '#3730a3' },
};

interface StatusBadgeProps {
  children: React.ReactNode;
  variant?: StatusColor;
}

export function StatusBadge({ children, variant = 'default' }: StatusBadgeProps) {
  const c = COLOR_MAP[variant];
  return (
    <span
      style={{
        display: 'inline-block',
        padding: '0.1875rem 0.625rem',
        borderRadius: '9999px',
        fontSize: '0.75rem',
        fontWeight: '600',
        textTransform: 'uppercase',
        letterSpacing: '0.05em',
        backgroundColor: c.bg,
        color: c.fg,
      }}
    >
      {children}
    </span>
  );
}
