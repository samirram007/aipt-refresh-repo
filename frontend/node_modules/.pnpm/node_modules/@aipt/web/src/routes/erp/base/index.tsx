import type { CSSProperties } from 'react'
import { useState } from 'react'
import { createFileRoute, Link } from '@tanstack/react-router'
import { BASE_MODULES, BASE_MODULE_GROUPS } from '@aipt/erp'

export const Route = createFileRoute('/erp/base/')({
  component: BaseModulesPage,
})

function BaseModulesPage() {
  const [search, setSearch] = useState('')
  const term = search.trim().toLowerCase()
  const modules = BASE_MODULES.filter(
    (item) => !term || `${item.label} ${item.key} ${item.description ?? ''}`.toLowerCase().includes(term)
  )

  return (
    <div>
      <div style={headerStyle}>
        <div>
          <h2 style={{ margin: 0, fontSize: '1.25rem', color: 'var(--foreground)' }}>Base modules</h2>
          <p style={{ margin: '0.25rem 0 0', color: 'var(--muted-foreground)', fontSize: '0.875rem' }}>
            Create, view, update and delete master data for all base modules.
          </p>
        </div>
        <input
          style={searchStyle}
          placeholder="Search base modules…"
          value={search}
          onChange={(event) => setSearch(event.target.value)}
        />
      </div>

      {BASE_MODULE_GROUPS.map((group) => {
        const items = modules.filter((item) => item.group === group)
        if (items.length === 0) return null

        return (
          <section key={group} style={{ marginTop: '1.5rem' }}>
            <h3 style={{ fontSize: '0.95rem', color: 'var(--muted-foreground)', margin: '0 0 0.5rem' }}>{group}</h3>
            <div style={gridStyle}>
              {items.map((item) => (
                <Link
                  key={item.key}
                  to="/erp/base/$module"
                  params={{ module: item.key }}
                  style={cardStyle}
                >
                  <span style={{ fontWeight: 600, color: 'var(--foreground)' }}>{item.label}</span>
                  {item.description && (
                    <span style={{ color: 'var(--muted-foreground)', fontSize: '0.8rem' }}>{item.description}</span>
                  )}
                </Link>
              ))}
            </div>
          </section>
        )
      })}

      {modules.length === 0 && (
        <p style={{ marginTop: '1.5rem', color: 'var(--muted-foreground)' }}>No base modules match your search.</p>
      )}
    </div>
  )
}

const headerStyle: CSSProperties = {
  display: 'flex',
  justifyContent: 'space-between',
  alignItems: 'flex-start',
  gap: '1rem',
  flexWrap: 'wrap',
}
const searchStyle: CSSProperties = {
  padding: '0.5rem 0.75rem',
  border: '1px solid var(--border)',
  borderRadius: '6px',
  fontSize: '0.875rem',
  minWidth: 'min(260px, 100%)',
  background: 'var(--card)',
  color: 'var(--foreground)',
}
const gridStyle: CSSProperties = {
  display: 'grid',
  gridTemplateColumns: 'repeat(auto-fill, minmax(230px, 1fr))',
  gap: '0.75rem',
}
const cardStyle: CSSProperties = {
  display: 'flex',
  flexDirection: 'column',
  gap: '0.2rem',
  padding: '0.85rem 1rem',
  background: 'var(--card)',
  border: '1px solid var(--border)',
  borderRadius: '8px',
  textDecoration: 'none',
}
