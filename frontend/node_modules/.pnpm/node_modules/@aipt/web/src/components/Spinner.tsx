interface SpinnerProps {
  size?: 'sm' | 'md' | 'lg';
}

export function Spinner({ size = 'md' }: SpinnerProps) {
  return (
    <div className={`spinner ${size === 'lg' ? 'spinner-lg' : ''}`} role="status" aria-label="Loading" />
  );
}
