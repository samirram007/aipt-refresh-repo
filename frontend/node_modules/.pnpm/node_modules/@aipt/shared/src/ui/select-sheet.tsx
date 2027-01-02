import { useEffect, useMemo, useRef, useState } from 'react';
import { Sheet } from './sheet';

export interface SelectOption {
  value: string;
  label: string;
  description?: string;
}

interface SelectSheetProps {
  value?: string | null;
  onChange: (value: string) => void;
  options: SelectOption[];
  placeholder?: string;
  title?: string;
  description?: string;
  disabled?: boolean;
  /**
   * When provided, search is done on the server (debounced).
   * Use this for long option lists instead of client-side filtering.
   */
  onSearch?: (query: string) => Promise<SelectOption[]>;
  serverSearch?: boolean;
  emptyText?: string;
  /** Show a button in the sheet that clears the current value. */
  clearable?: boolean;
  clearLabel?: string;
  /** When provided, show a + button beside search to create a new option. */
  onCreate?: (query: string) => void;
  createLabel?: string;
}

/**
 * Selectable field backed by a Base UI Sheet. For long lists, pass `onSearch`
 * to run debounced server-side search.
 */
export function SelectSheet({
  value,
  onChange,
  options,
  placeholder = 'Select…',
  title = 'Select',
  description,
  disabled = false,
  onSearch,
  serverSearch = false,
  emptyText = 'No options found',
  clearable = false,
  clearLabel = 'Clear selection',
  onCreate,
  createLabel = 'Add new',
}: SelectSheetProps) {
  const [open, setOpen] = useState(false);
  const [query, setQuery] = useState('');
  const [remoteOptions, setRemoteOptions] = useState<SelectOption[]>([]);
  const [loading, setLoading] = useState(false);
  const requestId = useRef(0);

  const selected = useMemo(
    () => (serverSearch ? remoteOptions : options).find((o) => o.value === value) ?? options.find((o) => o.value === value),
    [options, remoteOptions, value, serverSearch]
  );

  useEffect(() => {
    if (!open || !onSearch) return;
    const current = ++requestId.current;
    setLoading(true);
    const timer = window.setTimeout(() => {
      onSearch(query)
        .then((rows) => {
          if (current === requestId.current) setRemoteOptions(rows);
        })
        .catch(() => {
          if (current === requestId.current) setRemoteOptions([]);
        })
        .finally(() => {
          if (current === requestId.current) setLoading(false);
        });
    }, 300);

    return () => window.clearTimeout(timer);
  }, [open, query, onSearch]);

  const displayed = useMemo(() => {
    if (onSearch) return remoteOptions;
    const term = query.trim().toLowerCase();
    if (!term) return options;
    return options.filter((o) =>
      `${o.label} ${o.description ?? ''} ${o.value}`.toLowerCase().includes(term)
    );
  }, [options, remoteOptions, query, onSearch]);

  const pick = (next: string) => {
    onChange(next);
    setOpen(false);
    setQuery('');
  };

  return (
    <>
      <button
        type="button"
        disabled={disabled}
        onClick={() => setOpen(true)}
        style={{
          padding: '0.6rem 0.7rem',
          border: '1px solid var(--input, #d1d5db)',
          borderRadius: '8px',
          background: disabled ? 'var(--muted, #f3f4f6)' : 'var(--background, #fff)',
          textAlign: 'left',
          cursor: disabled ? 'not-allowed' : 'pointer',
          color: selected ? 'var(--foreground, #111827)' : 'var(--muted-foreground, #9ca3af)',
          display: 'flex',
          justifyContent: 'space-between',
          alignItems: 'center',
          gap: '0.5rem',
          width: '100%',
          fontSize: '0.875rem',
        }}
      >
        <span style={{ overflow: 'hidden', textOverflow: 'ellipsis', whiteSpace: 'nowrap' }}>
          {selected ? selected.label : placeholder}
        </span>
        <span aria-hidden style={{ color: 'var(--muted-foreground, #6b7280)' }}>▾</span>
      </button>

      <Sheet open={open} onOpenChange={(next) => { setOpen(next); if (!next) setQuery(''); }} title={title} description={description}>
        <div style={{ display: 'flex', gap: '0.5rem', width: '100%' }}>
          <input
            autoFocus
            value={query}
            onChange={(e) => setQuery(e.target.value)}
            placeholder="Search…"
            style={{
              padding: '0.6rem 0.7rem',
              border: '1px solid var(--input, #d1d5db)',
              borderRadius: '8px',
              flex: 1,
              minWidth: 0,
              background: 'var(--background, #fff)',
              color: 'var(--foreground, #111827)',
              fontSize: '0.875rem',
              outline: 'none',
            }}
          />
          {onCreate && (
            <button
              type="button"
              onClick={() => onCreate(query)}
              title={createLabel}
              style={{
                padding: '0.55rem 0.8rem',
                border: '1px solid var(--border, #d1d5db)',
                borderRadius: '8px',
                background: 'var(--primary, #1a237e)',
                color: 'var(--primary-foreground, #fff)',
                cursor: 'pointer',
                fontWeight: 700,
              }}
            >
              +
            </button>
          )}
        </div>
        {loading && <div style={{ color: 'var(--muted-foreground, #6b7280)', fontSize: '0.85rem' }}>Searching…</div>}
        {clearable && value && (
          <button
            type="button"
            onClick={() => pick('')}
            style={{
              textAlign: 'left',
              padding: '0.55rem 0.75rem',
              border: '1px dashed var(--border, #d1d5db)',
              borderRadius: '8px',
              background: 'var(--muted, #f9fafb)',
              color: 'var(--muted-foreground, #6b7280)',
              cursor: 'pointer',
              fontSize: '0.85rem',
            }}
          >
            {clearLabel}
          </button>
        )}
        <div style={{ display: 'flex', flexDirection: 'column', gap: '0.4rem' }}>
          {!loading && displayed.length === 0 && (
            <div style={{ color: 'var(--muted-foreground, #6b7280)', fontSize: '0.85rem', padding: '0.75rem 0' }}>{emptyText}</div>
          )}
          {displayed.map((option) => {
            const active = option.value === value;
            return (
              <button
                key={option.value}
                type="button"
                onClick={() => pick(option.value)}
                style={{
                  textAlign: 'left',
                  padding: '0.65rem 0.75rem',
                  border: active ? '1px solid var(--primary, #1a237e)' : '1px solid var(--border, #e5e7eb)',
                  borderRadius: '8px',
                  background: active ? 'var(--accent, #eef2ff)' : 'var(--background, #fff)',
                  color: 'var(--foreground, #111827)',
                  cursor: 'pointer',
                  transition: 'background 120ms ease, border-color 120ms ease',
                }}
                onMouseEnter={(event) => {
                  if (!active) event.currentTarget.style.background = 'var(--muted, #f9fafb)';
                }}
                onMouseLeave={(event) => {
                  if (!active) event.currentTarget.style.background = 'var(--background, #fff)';
                }}
              >
                <div style={{ fontWeight: 600, fontSize: '0.9rem', color: 'var(--foreground, #111827)' }}>{option.label}</div>
                {option.description && (
                  <div style={{ fontSize: '0.78rem', color: 'var(--muted-foreground, #6b7280)', marginTop: '0.1rem' }}>{option.description}</div>
                )}
              </button>
            );
          })}
        </div>
      </Sheet>
    </>
  );
}
