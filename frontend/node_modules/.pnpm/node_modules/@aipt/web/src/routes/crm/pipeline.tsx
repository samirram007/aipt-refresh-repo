import { createFileRoute, Link } from '@tanstack/react-router'
import { useQuery } from '@tanstack/react-query'
import { API } from '@aipt/shared'
import type { Deal } from '@aipt/shared'
import { Spinner } from '../../components/Spinner'
import { EmptyState } from '../../components/EmptyState'

const STAGE_ORDER = ['prospecting', 'qualification', 'needs_analysis', 'proposal', 'negotiation', 'closed_won', 'closed_lost']
const STAGE_LABELS: Record<string, string> = {
  prospecting: 'Prospecting',
  qualification: 'Qualification',
  needs_analysis: 'Needs Analysis',
  proposal: 'Proposal',
  negotiation: 'Negotiation',
  closed_won: 'Closed Won',
  closed_lost: 'Closed Lost',
}

export const Route = createFileRoute('/crm/pipeline')({
  component: PipelinePage,
})

function PipelinePage() {
  const { data, isLoading, error } = useQuery({
    queryKey: ['deals'],
    queryFn: () => API.crm.deals.list(),
    enabled: !!localStorage.getItem('token'),
  })

  if (isLoading) {
    return (
      <div style={{ padding: '3rem 1rem', textAlign: 'center', color: '#6b7280' }}>
        <Spinner />
        <p style={{ marginTop: '0.5rem' }}>Loading pipeline…</p>
      </div>
    )
  }
  if (error) {
    return (
      <div style={{ padding: '2rem', color: '#dc2626', textAlign: 'center' }}>
        <p>Error loading pipeline.</p>
        <p style={{ fontSize: '0.875rem', marginTop: '0.25rem' }}>{String(error)}</p>
      </div>
    )
  }

  const deals: Deal[] = data?.data ?? []
  const byStage: Record<string, Deal[]> = {}
  STAGE_ORDER.forEach((s) => (byStage[s] = []))
  deals.forEach((d) => { if (byStage[d.stage]) byStage[d.stage].push(d) })

  const total = deals.reduce((sum, d) => sum + Number(d.value || 0), 0)
  const openTotal = deals.filter((d) => !['closed_won', 'closed_lost'].includes(d.stage)).reduce((sum, d) => sum + Number(d.value || 0), 0)

  return (
    <div style={{ padding: '1.5rem' }}>
      <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '1rem', flexWrap: 'wrap', gap: '0.5rem' }}>
        <div>
          <h1 style={{ margin: 0, fontSize: '1.25rem' }}>Sales Pipeline</h1>
          <p style={{ margin: '0.25rem 0 0', color: '#6b7280', fontSize: '0.875rem' }}>Deals grouped by pipeline stage</p>
        </div>
        <Link to="/crm/deals" style={{ padding: '0.5rem 1rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', textDecoration: 'none' }}>Back to Deals</Link>
      </div>

      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(240px, 1fr))', gap: '0.75rem', marginBottom: '0.5rem' }}>
        <div style={{ padding: '0.75rem', background: '#f5f7fa', borderRadius: '6px' }}>
          <div style={{ fontSize: '0.8rem', color: '#6b7280' }}>Total Value</div>
          <div style={{ fontSize: '1.25rem', fontWeight: '700' }}>{total.toLocaleString()}</div>
        </div>
        <div style={{ padding: '0.75rem', background: '#f5f7fa', borderRadius: '6px' }}>
          <div style={{ fontSize: '0.8rem', color: '#6b7280' }}>Open Value</div>
          <div style={{ fontSize: '1.25rem', fontWeight: '700' }}>{openTotal.toLocaleString()}</div>
        </div>
      </div>

      <div style={{ display: 'flex', gap: '0.75rem', overflowX: 'auto', paddingBottom: '1rem' }}>
        {STAGE_ORDER.map((stage) => {
          const stageDeals = byStage[stage]
          const stageTotal = stageDeals.reduce((sum, d) => sum + Number(d.value || 0), 0)
          return (
            <div key={stage} style={{ minWidth: '260px', background: '#fff', border: '1px solid #e5e7eb', borderRadius: '8px', display: 'flex', flexDirection: 'column' }}>
              <div style={{ padding: '0.75rem', borderBottom: '1px solid #e5e7eb', display: 'flex', justifyContent: 'space-between', alignItems: 'center', background: '#f3f4f6', borderRadius: '6px 6px 0 0' }}>
                <div style={{ fontWeight: '700', fontSize: '0.875rem' }}>{STAGE_LABELS[stage]}</div>
                <div style={{ fontSize: '0.75rem', color: '#6b7280' }}>{stageTotal.toLocaleString()}</div>
              </div>
              <div style={{ padding: '0.5rem', minHeight: '200px', display: 'flex', flexDirection: 'column', gap: '0.5rem' }}>
                {stageDeals.length === 0 ? (
                  <div style={{ fontSize: '0.75rem', color: '#9ca3af', marginTop: 'auto', textAlign: 'center', padding: '1rem' }}>No deals</div>
                ) : (
                  stageDeals.map((d) => (
                    <div key={d.id} style={{ padding: '0.6rem', border: '1px solid #e5e7eb', borderRadius: '6px', background: '#fafafa', cursor: 'pointer', fontSize: '0.85rem' }}>
                      <div style={{ fontWeight: '600', color: '#111827' }}>{d.title}</div>
                      <div style={{ fontSize: '0.75rem', color: '#6b7280' }}>{Number(d.value ?? 0).toLocaleString()}</div>
                      <div style={{ fontSize: '0.7rem', color: '#9ca3ab', marginTop: '0.25rem' }}>{d.expected_close_date ?? 'No close date'}</div>
                    </div>
                  ))
                )}
              </div>
            </div>
          )
        })}
        <div style={{ minWidth: '260px', background: '#fff', border: '1px solid #e5e7eb', borderRadius: '8px', display: 'flex', flexDirection: 'column', flexShrink: 0 }}>
          <div style={{ padding: '0.75rem', borderBottom: '1px solid #e5e7eb', background: '#f3f4f6', borderRadius: '6px 6px 0 0' }}>
            <div style={{ fontWeight: '700', fontSize: '0.875rem' }}>Add Deal</div>
          </div>
          <div style={{ padding: '0.5rem', display: 'flex', alignItems: 'center', justifyContent: 'center', minHeight: '200px' }}>
            <Link to="/crm/deals" style={{ padding: '0.5rem 1rem', background: '#1a237e', color: 'white', borderRadius: '4px', textDecoration: 'none', fontSize: '0.85rem' }}>+ Create Deal</Link>
          </div>
        </div>
      </div>

      {deals.length === 0 && (
        <EmptyState title="No opportunities in pipeline" description="Create your first deal to start tracking your sales pipeline." />
      )}
    </div>
  )
}



