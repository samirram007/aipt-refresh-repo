import { useMemo, useState } from 'react';
import { EmptyState } from './EmptyState';
import { Spinner } from './Spinner';

interface Column<T> {
  key: keyof T | string;
  label: string;
  sortable?: boolean;
  render?: (value: any, row: T) => React.ReactNode;
}

interface DataTableProps<T> {
  columns: Column<T>[];
  data: T[];
  loading?: boolean;
  error?: string | null;
  emptyTitle?: string;
  emptyDescription?: string;
  pageSize?: number;
}

export function DataTable<T extends Record<string, any>>({
  columns,
  data,
  loading = false,
  error = null,
  emptyTitle = 'No records found',
  emptyDescription = 'Try adjusting your search or filters.',
  pageSize = 10,
}: DataTableProps<T>) {
  const [page, setPage] = useState(1);
  const [search, setSearch] = useState('');
  const [sort, setSort] = useState<{ key: string; dir: 'asc' | 'desc' } | null>(null);

  const filtered = useMemo(() => {
    const term = search.toLowerCase();
    return data.filter((row) =>
      columns.some((c) => {
        const v = row[c.key];
        return v != null && String(v).toLowerCase().includes(term);
      })
    );
  }, [data, search, columns]);

  const sorted = useMemo(() => {
    if (!sort) return filtered;
    return [...filtered].sort((a, b) => {
      const av = a[sort.key];
      const bv = b[sort.key];
      if (av < bv) return sort.dir === 'asc' ? -1 : 1;
      if (av > bv) return sort.dir === 'asc' ? 1 : -1;
      return 0;
    });
  }, [filtered, sort]);

  const totalPages = Math.max(1, Math.ceil(sorted.length / pageSize));
  const currentPage = Math.min(page, totalPages);
  const start = (currentPage - 1) * pageSize;
  const pageData = sorted.slice(start, start + pageSize);

  if (loading) {
    return (
      <div style={{ padding: '3rem 1rem', textAlign: 'center', color: 'var(--muted-foreground)' }}>
        <Spinner />
        <p style={{ marginTop: '0.5rem' }}>Loading…</p>
      </div>
    );
  }

  if (error) {
    return (
      <div style={{ padding: '2rem', color: 'var(--destructive)', textAlign: 'center' }}>
        <p>Error loading data.</p>
        <p style={{ fontSize: '0.875rem', marginTop: '0.25rem' }}>{error}</p>
      </div>
    );
  }

  if (sorted.length === 0) {
    return <EmptyState title={emptyTitle} description={emptyDescription} />;
  }

  return (
    <div style={{ overflowX: 'auto' }}>
      <table style={{ width: '100%', borderCollapse: 'collapse', fontSize: '0.875rem' }}>
        <thead>
          <tr style={{ textAlign: 'left', borderBottom: '1px solid var(--border)' }}>
            {columns.map((c) => (
              <th
                key={String(c.key)}
                style={{
                  padding: '0.75rem 0.5rem',
                  color: 'var(--muted-foreground)',
                  fontWeight: '600',
                  cursor: c.sortable ? 'pointer' : 'default',
                  userSelect: 'none',
                  ...(c.sortable && sort?.key === String(c.key)
                    ? { paddingRight: '1.5rem' }
                    : {}),
                }}
                onClick={() => {
                  if (!c.sortable) return;
                  const key = String(c.key);
                  setSort((s) =>
                    s?.key === key ? { key, dir: s.dir === 'asc' ? 'desc' : 'asc' } : { key, dir: 'asc' }
                  );
                }}
              >
                {c.label}
                {c.sortable && sort?.key === String(c.key) && (
                  <span style={{ marginLeft: '0.25rem' }}>{sort.dir === 'asc' ? '▲' : '▼'}</span>
                )}
              </th>
            ))}
          </tr>
        </thead>
        <tbody>
          {pageData.map((row, i) => (
            <tr
              key={i}
              style={{
                borderBottom: '1px solid var(--border)',
              }}
            >
              {columns.map((c) => (
                <td
                  key={String(c.key)}
                  style={{ padding: '0.75rem 0.5rem', color: 'var(--foreground)' }}
                >
                  {c.render ? c.render(row[c.key], row) : String(row[c.key] ?? '-')}
                </td>
              ))}
            </tr>
          ))}
        </tbody>
      </table>

      {totalPages > 1 && (
        <div
          style={{
            display: 'flex',
            alignItems: 'center',
            justifyContent: 'space-between',
            marginTop: '0.75rem',
            fontSize: '0.875rem',
            color: 'var(--muted-foreground)',
          }}
        >
          <div>
            Showing <b>{start + 1}</b> to <b>{Math.min(start + pageSize, sorted.length)}</b> of <b>{sorted.length}</b>
          </div>
          <div style={{ display: 'flex', gap: '0.25rem' }}>
            <button
              disabled={currentPage === 1}
              onClick={() => setPage(currentPage - 1)}
              style={{
                padding: '0.25rem 0.625rem',
                border: '1px solid var(--border)',
                borderRadius: '0.375rem',
                background: currentPage === 1 ? 'var(--muted)' : 'var(--card)',
                cursor: currentPage === 1 ? 'not-allowed' : 'pointer',
                color: currentPage === 1 ? 'var(--muted-foreground)' : 'var(--foreground)',
              }}
            >
              Prev
            </button>
            <span style={{ margin: '0 0.25rem' }}>{currentPage} / {totalPages}</span>
            <button
              disabled={currentPage === totalPages}
              onClick={() => setPage(currentPage + 1)}
              style={{
                padding: '0.25rem 0.625rem',
                border: '1px solid var(--border)',
                borderRadius: '0.375rem',
                background: currentPage === totalPages ? 'var(--muted)' : 'var(--card)',
                cursor: currentPage === totalPages ? 'not-allowed' : 'pointer',
                color: currentPage === totalPages ? 'var(--muted-foreground)' : 'var(--foreground)',
              }}
            >
              Next
            </button>
          </div>
        </div>
      )}

      <div
        style={{
          marginTop: '0.5rem',
          display: 'flex',
          gap: '0.5rem',
          alignItems: 'center',
        }}
      >
        <input
          type="text"
          placeholder="Search…"
          value={search}
          onChange={(e) => {
            setSearch(e.target.value);
            setPage(1);
          }}
          style={{
            padding: '0.5rem 0.75rem',
            border: '1px solid var(--border)',
            borderRadius: '0.375rem',
            width: 'min(260px, 100%)',
            background: 'var(--card)',
            color: 'var(--foreground)',
          }}
        />
      </div>
    </div>
  );
}
