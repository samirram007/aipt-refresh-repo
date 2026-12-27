import { createFileRoute, Link } from '@tanstack/react-router'
import { useQuery } from '@tanstack/react-query'
import { API } from '@aipt/shared'
import { DataTable } from '../../components/DataTable'
import { StatusBadge } from '../../components/StatusBadge'

const STATUS_COLORS: Record<string, string> = {
  pending: 'warning',
  completed: 'success',
  overdue: 'danger',
}

export const Route = createFileRoute('/crm/follow-ups')({
  component: FollowUpsPage,
})

function FollowUpsPage() {
  const { data: activitiesData, isLoading, error } = useQuery({
    queryKey: ['activities'],
    queryFn: () => API.crm.activities.list(),
    enabled: !!localStorage.getItem('token'),
  })

  const followUps: any[] = ((activitiesData as any)?.data ?? activitiesData ?? []).filter((a: any) => a.status !== 'completed')

  return (
    <div style={{ padding: '1.5rem' }}>
      <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '1rem' }}>
        <div>
          <h1 style={{ margin: 0, fontSize: '1.25rem' }}>Follow-ups</h1>
          <p style={{ margin: '0.25rem 0 0', color: '#6b7280', fontSize: '0.875rem' }}>Pending and overdue follow-ups needing your attention</p>
        </div>
        <Link to="/crm/activities" style={{ padding: '0.5rem 1rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', textDecoration: 'none' }}>All Activities</Link>
      </div>

      <DataTable
        columns={[
          { key: 'subject', label: 'Subject', sortable: true },
          { key: 'type', label: 'Type', sortable: true },
          {
            key: 'status',
            label: 'Status',
            sortable: true,
            render: (v: string) => <StatusBadge variant={STATUS_COLORS[v] as any}>{v}</StatusBadge>,
          },
          { key: 'due_date', label: 'Due Date', sortable: true },
        ] as any}
        data={followUps}
        loading={isLoading}
        error={error ? (error as Error).message : null}
        emptyTitle="No follow-ups"
        emptyDescription="You're caught up — no pending or overdue follow-ups."
      />
    </div>
  )
}



