import type { DocumentMeta, DocumentStatus } from '@aipt/shared';

interface DocumentStatsProps {
  meta?: DocumentMeta;
  activeStatus: string;
  onSelectStatus: (status: string) => void;
}

const STAT_CARDS: { status: DocumentStatus | ''; label: string; color: string; background: string }[] = [
  { status: '', label: 'All documents', color: '#1a237e', background: '#eef2ff' },
  { status: 'draft', label: 'Draft', color: '#374151', background: '#f3f4f6' },
  { status: 'in_review', label: 'In review', color: '#92400e', background: '#fef3c7' },
  { status: 'approved', label: 'Approved', color: '#1d4ed8', background: '#dbeafe' },
  { status: 'published', label: 'Published', color: '#166534', background: '#dcfce7' },
];

export function DocumentStats({ meta, activeStatus, onSelectStatus }: DocumentStatsProps) {
  const counts = meta?.counts;
  if (!counts) return null;

  return (
    <div
      style={{
        display: 'grid',
        gridTemplateColumns: 'repeat(auto-fit, minmax(140px, 1fr))',
        gap: '0.75rem',
        marginBottom: '1rem',
      }}
    >
      {STAT_CARDS.map((card) => {
        const value = card.status === '' ? counts.total : counts.byStatus[card.status] ?? 0;
        const active = activeStatus === card.status;
        return (
          <button
            key={card.label}
            type="button"
            onClick={() => onSelectStatus(card.status)}
            aria-pressed={active}
            style={{
              textAlign: 'left',
              padding: '0.75rem 0.9rem',
              border: active ? `1px solid ${card.color}` : '1px solid #e5e7eb',
              borderRadius: '10px',
              background: active ? card.background : '#fff',
              cursor: 'pointer',
              display: 'flex',
              flexDirection: 'column',
              gap: '0.2rem',
            }}
          >
            <span style={{ fontSize: '1.4rem', fontWeight: 700, color: card.color }}>{value}</span>
            <span style={{ fontSize: '0.78rem', color: '#4b5563' }}>{card.label}</span>
          </button>
        );
      })}
    </div>
  );
}
