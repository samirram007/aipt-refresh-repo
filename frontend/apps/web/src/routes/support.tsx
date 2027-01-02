import { useEffect, useMemo, useState } from 'react'
import { createFileRoute, Link } from '@tanstack/react-router'
import { Modal, SelectSheet, toast } from '@aipt/shared'
import {
  PlusIcon,
  TicketIcon,
  Trash2Icon,
  LifeBuoyIcon,
} from '@aipt/shared/ui/icons'
import { useAuth } from '../lib/authProvider'

export const Route = createFileRoute('/support')({
  component: SupportTicketsPage,
})

type TicketStatus = 'open' | 'in_progress' | 'resolved'
type TicketPriority = 'low' | 'medium' | 'high' | 'urgent'

interface SupportTicket {
  id: string
  subject: string
  category: string
  priority: TicketPriority
  status: TicketStatus
  description: string
  createdAt: string
  updatedAt: string
}

const TICKETS_STORAGE_KEY = 'aipt_support_tickets_v1'

const CATEGORY_OPTIONS = [
  { value: 'account', label: 'Account & login' },
  { value: 'documents', label: 'Documents' },
  { value: 'stock', label: 'Stock & vouchers' },
  { value: 'billing', label: 'Billing' },
  { value: 'bug', label: 'Bug report' },
  { value: 'other', label: 'Other' },
]

const PRIORITY_OPTIONS = [
  { value: 'low', label: 'Low' },
  { value: 'medium', label: 'Medium' },
  { value: 'high', label: 'High' },
  { value: 'urgent', label: 'Urgent' },
]

const STATUS_OPTIONS = [
  { value: 'open', label: 'Open' },
  { value: 'in_progress', label: 'In progress' },
  { value: 'resolved', label: 'Resolved' },
]

const PRIORITY_STYLES: Record<TicketPriority, string> = {
  low: 'border-slate-400/40 bg-slate-500/10 text-slate-500',
  medium: 'border-blue-500/40 bg-blue-500/10 text-blue-500',
  high: 'border-amber-500/40 bg-amber-500/10 text-amber-500',
  urgent: 'border-red-500/40 bg-red-500/10 text-red-500',
}

const STATUS_STYLES: Record<TicketStatus, string> = {
  open: 'border-primary/40 bg-primary/10 text-primary',
  in_progress: 'border-amber-500/40 bg-amber-500/10 text-amber-500',
  resolved: 'border-emerald-500/40 bg-emerald-500/10 text-emerald-500',
}

function readTickets(): SupportTicket[] {
  if (typeof localStorage === 'undefined') return []
  try {
    const raw = localStorage.getItem(TICKETS_STORAGE_KEY)
    if (!raw) return []
    const parsed = JSON.parse(raw)
    return Array.isArray(parsed) ? (parsed as SupportTicket[]) : []
  } catch {
    return []
  }
}

function writeTickets(tickets: SupportTicket[]) {
  if (typeof localStorage === 'undefined') return
  localStorage.setItem(TICKETS_STORAGE_KEY, JSON.stringify(tickets))
}

function formatDate(value: string) {
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) return value
  return date.toLocaleString(undefined, { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' })
}

function SupportTicketsPage() {
  const { user } = useAuth()
  const [tickets, setTickets] = useState<SupportTicket[]>(() => readTickets())
  const [statusFilter, setStatusFilter] = useState('all')
  const [modalOpen, setModalOpen] = useState(false)

  const [subject, setSubject] = useState('')
  const [category, setCategory] = useState('other')
  const [priority, setPriority] = useState<TicketPriority>('medium')
  const [description, setDescription] = useState('')
  const [formError, setFormError] = useState('')

  useEffect(() => {
    setTickets(readTickets())
  }, [])

  useEffect(() => {
    writeTickets(tickets)
  }, [tickets])

  const filteredTickets = useMemo(
    () => (statusFilter === 'all' ? tickets : tickets.filter((ticket) => ticket.status === statusFilter)),
    [tickets, statusFilter],
  )

  const counts = useMemo(
    () => ({
      total: tickets.length,
      open: tickets.filter((ticket) => ticket.status === 'open').length,
      inProgress: tickets.filter((ticket) => ticket.status === 'in_progress').length,
      resolved: tickets.filter((ticket) => ticket.status === 'resolved').length,
    }),
    [tickets],
  )

  const openCreate = () => {
    setSubject('')
    setCategory('other')
    setPriority('medium')
    setDescription('')
    setFormError('')
    setModalOpen(true)
  }

  const handleCreate = (event: React.FormEvent) => {
    event.preventDefault()
    if (!subject.trim()) {
      setFormError('Subject is required.')
      return
    }
    if (description.trim().length < 10) {
      setFormError('Describe the issue in at least 10 characters.')
      return
    }
    const now = new Date().toISOString()
    const ticket: SupportTicket = {
      id: `TKT-${Date.now().toString(36).toUpperCase()}`,
      subject: subject.trim(),
      category,
      priority,
      status: 'open',
      description: description.trim(),
      createdAt: now,
      updatedAt: now,
    }
    setTickets((current) => [ticket, ...current])
    setModalOpen(false)
    toast.success('Support ticket created', ticket.id)
  }

  const updateStatus = (id: string, status: TicketStatus) => {
    setTickets((current) =>
      current.map((ticket) =>
        ticket.id === id ? { ...ticket, status, updatedAt: new Date().toISOString() } : ticket,
      ),
    )
    toast.success(`Ticket ${status === 'resolved' ? 'resolved' : status === 'in_progress' ? 'marked in progress' : 'reopened'}`)
  }

  const removeTicket = (id: string) => {
    if (!window.confirm(`Delete ticket ${id}?`)) return
    setTickets((current) => current.filter((ticket) => ticket.id !== id))
    toast.success('Ticket deleted')
  }

  return (
    <div className="mx-auto max-w-5xl space-y-6">
      <div className="flex flex-wrap items-start justify-between gap-3">
        <div>
          <h1 className="flex items-center gap-2 text-2xl font-semibold tracking-tight text-foreground">
            <LifeBuoyIcon className="size-5 text-primary" />
            Support Tickets
          </h1>
          <p className="mt-1 text-sm text-muted-foreground">
            Report an issue or ask for help. Tickets are saved in this browser for {user?.email ?? 'your account'}.
          </p>
        </div>
        <div className="flex flex-wrap gap-2">
          <Link
            to="/faqs"
            className="rounded-lg border border-border bg-card px-3 py-2 text-sm font-medium text-foreground transition-colors hover:bg-accent"
          >
            Read FAQs
          </Link>
          <button
            type="button"
            onClick={openCreate}
            className="inline-flex items-center gap-1.5 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-opacity hover:opacity-90"
          >
            <PlusIcon className="size-4" />
            New Ticket
          </button>
        </div>
      </div>

      <div className="grid gap-3 sm:grid-cols-4">
        {[
          { label: 'Total tickets', value: counts.total },
          { label: 'Open', value: counts.open },
          { label: 'In progress', value: counts.inProgress },
          { label: 'Resolved', value: counts.resolved },
        ].map((card) => (
          <div key={card.label} className="rounded-xl border border-border bg-card p-4">
            <p className="text-2xl font-semibold text-foreground">{card.value}</p>
            <p className="mt-0.5 text-xs text-muted-foreground">{card.label}</p>
          </div>
        ))}
      </div>

      <div className="flex flex-wrap gap-2">
        {[{ value: 'all', label: 'All' }, ...STATUS_OPTIONS].map((option) => (
          <button
            key={option.value}
            type="button"
            onClick={() => setStatusFilter(option.value)}
            className={`rounded-full border px-3 py-1 text-xs font-medium transition-colors ${
              statusFilter === option.value
                ? 'border-primary bg-primary text-primary-foreground'
                : 'border-border bg-background text-muted-foreground hover:bg-accent hover:text-foreground'
            }`}
          >
            {option.label}
          </button>
        ))}
      </div>

      {filteredTickets.length === 0 ? (
        <div className="rounded-2xl border border-dashed border-border bg-card p-10 text-center">
          <TicketIcon className="mx-auto size-8 text-muted-foreground" />
          <p className="mt-3 font-medium text-foreground">
            {tickets.length === 0 ? 'No support tickets yet' : 'No tickets with this status'}
          </p>
          <p className="mt-1 text-sm text-muted-foreground">
            {tickets.length === 0 ? 'Create a ticket when you need help from the support team.' : 'Choose another status filter.'}
          </p>
          {tickets.length === 0 ? (
            <button
              type="button"
              onClick={openCreate}
              className="mt-4 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:opacity-90"
            >
              Create your first ticket
            </button>
          ) : null}
        </div>
      ) : (
        <div className="space-y-3">
          {filteredTickets.map((ticket) => (
            <article key={ticket.id} className="rounded-xl border border-border bg-card p-4">
              <div className="flex flex-wrap items-start justify-between gap-3">
                <div className="min-w-0">
                  <div className="flex flex-wrap items-center gap-2">
                    <span className="font-mono text-xs font-semibold text-muted-foreground">{ticket.id}</span>
                    <span className={`inline-flex rounded-full border px-2 py-0.5 text-[11px] font-medium ${STATUS_STYLES[ticket.status]}`}>
                      {STATUS_OPTIONS.find((item) => item.value === ticket.status)?.label ?? ticket.status}
                    </span>
                    <span className={`inline-flex rounded-full border px-2 py-0.5 text-[11px] font-medium ${PRIORITY_STYLES[ticket.priority]}`}>
                      {ticket.priority}
                    </span>
                  </div>
                  <h2 className="mt-2 text-base font-semibold text-foreground">{ticket.subject}</h2>
                  <p className="mt-1 text-xs text-muted-foreground">
                    {CATEGORY_OPTIONS.find((item) => item.value === ticket.category)?.label ?? ticket.category}
                    {' · '}Created {formatDate(ticket.createdAt)}
                  </p>
                </div>
                <div className="flex flex-wrap items-center gap-2">
                  <select
                    value={ticket.status}
                    onChange={(event) => updateStatus(ticket.id, event.target.value as TicketStatus)}
                    aria-label={`Status for ${ticket.id}`}
                    className="rounded-lg border border-border bg-background px-2.5 py-1.5 text-xs text-foreground outline-none focus:border-ring"
                  >
                    {STATUS_OPTIONS.map((option) => (
                      <option key={option.value} value={option.value}>{option.label}</option>
                    ))}
                  </select>
                  <button
                    type="button"
                    onClick={() => removeTicket(ticket.id)}
                    aria-label={`Delete ${ticket.id}`}
                    className="inline-flex items-center gap-1 rounded-lg border border-destructive/40 bg-background px-2.5 py-1.5 text-xs font-medium text-destructive transition-colors hover:bg-destructive/10"
                  >
                    <Trash2Icon className="size-3.5" />
                    Delete
                  </button>
                </div>
              </div>
              <p className="mt-3 whitespace-pre-wrap rounded-lg border border-border bg-background/60 p-3 text-sm leading-relaxed text-muted-foreground">
                {ticket.description}
              </p>
            </article>
          ))}
        </div>
      )}

      <Modal isOpen={modalOpen} onClose={() => setModalOpen(false)} title="New support ticket" description="Tell us what happened so support can help.">
        <form onSubmit={handleCreate} className="flex flex-col gap-3">
          <label className="flex flex-col gap-1 text-sm text-foreground">
            Subject
            <input
              value={subject}
              onChange={(event) => setSubject(event.target.value)}
              placeholder="Short summary of the issue"
              maxLength={160}
              required
              className="rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground outline-none placeholder:text-muted-foreground focus:border-ring"
            />
          </label>
          <div className="grid gap-3 sm:grid-cols-2">
            <div className="flex flex-col gap-1 text-sm text-foreground">
              Category
              <SelectSheet value={category} onChange={setCategory} options={CATEGORY_OPTIONS} title="Ticket category" />
            </div>
            <div className="flex flex-col gap-1 text-sm text-foreground">
              Priority
              <SelectSheet
                value={priority}
                onChange={(value) => setPriority(value as TicketPriority)}
                options={PRIORITY_OPTIONS}
                title="Ticket priority"
              />
            </div>
          </div>
          <label className="flex flex-col gap-1 text-sm text-foreground">
            Description
            <textarea
              value={description}
              onChange={(event) => setDescription(event.target.value)}
              placeholder="Describe the issue, page and steps to reproduce it."
              rows={5}
              required
              className="resize-y rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground outline-none placeholder:text-muted-foreground focus:border-ring"
            />
          </label>
          {formError ? <p className="text-sm text-destructive">{formError}</p> : null}
          <div className="flex justify-end gap-2">
            <button
              type="button"
              onClick={() => setModalOpen(false)}
              className="rounded-lg border border-border px-3 py-2 text-sm text-foreground hover:bg-accent"
            >
              Cancel
            </button>
            <button
              type="submit"
              className="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:opacity-90"
            >
              Create ticket
            </button>
          </div>
        </form>
      </Modal>
    </div>
  )
}
