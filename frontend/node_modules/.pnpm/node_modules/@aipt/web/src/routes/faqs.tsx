import { useMemo, useState } from 'react'
import { createFileRoute, Link } from '@tanstack/react-router'
import {
  BookOpenIcon,
  ChevronDownIcon,
  HelpCircleIcon,
  SearchIcon,
} from '@aipt/shared/ui/icons'

export const Route = createFileRoute('/faqs')({
  component: FaqsPage,
})

interface FaqItem {
  question: string
  answer: string
  category: string
}

const FAQ_ITEMS: FaqItem[] = [
  {
    category: 'Account',
    question: 'How do I update my profile details?',
    answer: 'Open the profile menu and choose Profile, or press Ctrl/Cmd + Shift + P. You can change your name and email on the Profile page. Saved changes appear across the workspace after the page refreshes your session.',
  },
  {
    category: 'Account',
    question: 'How do I change my profile image?',
    answer: 'Open Profile from the profile menu. Use Upload photo or Change photo to choose a JPG, PNG, GIF or WebP image up to 2 MB. You can remove the image at any time with Remove photo.',
  },
  {
    category: 'Account',
    question: 'How do I change my password?',
    answer: 'Choose Change Password from the profile menu, or press Ctrl/Cmd + Shift + D. Enter your current password and the new password twice. The new password must have at least 6 characters.',
  },
  {
    category: 'Account',
    question: 'How do I change the workspace background?',
    answer: 'Choose Change Background from the profile menu, or press Ctrl/Cmd + Shift + B. Pick a preset, a solid color, or an image URL. The background is saved on this device. Use Reset to default to return to the theme background.',
  },
  {
    category: 'Account',
    question: 'How do I sign out?',
    answer: 'Choose Log out from the profile menu, or press Ctrl/Cmd + Shift + Q. The app clears your local session and signs out the current token.',
  },
  {
    category: 'Documents',
    question: 'Where are my documents?',
    answer: 'Open Documents from the profile menu or the sidebar. You can create, edit, share, download, search and filter documents. Use the Table and Grid toggle to change the view.',
  },
  {
    category: 'Documents',
    question: 'Why can another user not see my document?',
    answer: 'Documents are private by default. Use the Share button on a document to give another user View, Edit or Manage access. Admins and the document owner can always see the document.',
  },
  {
    category: 'Stock documents',
    question: 'Why does a Conversion Journal need two entries?',
    answer: 'A Conversion Journal changes stock from one form to another. Add at least one inward entry and one outward entry before you save the voucher.',
  },
  {
    category: 'Stock documents',
    question: 'Can I create more than one Opening Stock voucher?',
    answer: 'No. Only one Opening Stock voucher is allowed for each fiscal year. Edit the existing voucher instead.',
  },
  {
    category: 'Stock documents',
    question: 'How do I fix a missing voucher type error?',
    answer: 'If a stock page says its voucher type is missing, run the company voucher seed command from the API, then refresh the page. For example: php artisan voucher:seed-classes.',
  },
  {
    category: 'Support',
    question: 'How do I contact support?',
    answer: 'Open Support Tickets from the profile menu. Create a ticket with a subject, category, priority and description. Your tickets are saved in this browser so you can review them later.',
  },
  {
    category: 'Support',
    question: 'Where can I find shortcuts and guides?',
    answer: 'Open the Help Center from the profile menu. It lists common guides, keyboard shortcuts and links to FAQs, documents and support tickets.',
  },
]

const CATEGORIES = ['All', ...Array.from(new Set(FAQ_ITEMS.map((item) => item.category)))]

function FaqsPage() {
  const [search, setSearch] = useState('')
  const [category, setCategory] = useState('All')
  const [openIndex, setOpenIndex] = useState<number | null>(0)

  const filtered = useMemo(() => {
    const term = search.trim().toLowerCase()
    return FAQ_ITEMS.filter((item) => {
      if (category !== 'All' && item.category !== category) return false
      if (!term) return true
      return `${item.question} ${item.answer} ${item.category}`.toLowerCase().includes(term)
    })
  }, [search, category])

  return (
    <div className="mx-auto max-w-4xl space-y-6">
      <div className="flex flex-wrap items-start justify-between gap-3">
        <div>
          <h1 className="flex items-center gap-2 text-2xl font-semibold tracking-tight text-foreground">
            <HelpCircleIcon className="size-5 text-primary" />
            Frequently asked questions
          </h1>
          <p className="mt-1 text-sm text-muted-foreground">
            Find quick answers about your account, documents, stock vouchers and support.
          </p>
        </div>
        <Link
          to="/help"
          className="inline-flex items-center gap-2 rounded-lg border border-border bg-card px-3 py-2 text-sm font-medium text-foreground transition-colors hover:bg-accent"
        >
          <BookOpenIcon className="size-4" />
          Help Center
        </Link>
      </div>

      <div className="rounded-2xl border border-border bg-card p-4">
        <div className="relative">
          <SearchIcon className="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground" />
          <input
            type="search"
            value={search}
            onChange={(event) => {
              setSearch(event.target.value)
              setOpenIndex(null)
            }}
            placeholder="Search FAQs…"
            className="h-10 w-full rounded-lg border border-border bg-background pr-3 pl-9 text-sm text-foreground outline-none placeholder:text-muted-foreground focus:border-ring focus:ring-2 focus:ring-ring/20"
          />
        </div>
        <div className="mt-3 flex flex-wrap gap-2">
          {CATEGORIES.map((item) => (
            <button
              key={item}
              type="button"
              onClick={() => {
                setCategory(item)
                setOpenIndex(null)
              }}
              className={`rounded-full border px-3 py-1 text-xs font-medium transition-colors ${
                category === item
                  ? 'border-primary bg-primary text-primary-foreground'
                  : 'border-border bg-background text-muted-foreground hover:bg-accent hover:text-foreground'
              }`}
            >
              {item}
            </button>
          ))}
        </div>
      </div>

      {filtered.length === 0 ? (
        <div className="rounded-2xl border border-dashed border-border bg-card p-10 text-center">
          <p className="font-medium text-foreground">No FAQs match your search.</p>
          <p className="mt-1 text-sm text-muted-foreground">Try another word or choose a different category.</p>
          <Link to="/support" className="mt-4 inline-flex rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:opacity-90">
            Ask support
          </Link>
        </div>
      ) : (
        <div className="space-y-3">
          {filtered.map((item, index) => {
            const open = openIndex === index
            return (
              <div key={`${item.category}-${item.question}`} className="overflow-hidden rounded-xl border border-border bg-card">
                <button
                  type="button"
                  onClick={() => setOpenIndex(open ? null : index)}
                  aria-expanded={open}
                  className="flex w-full items-center justify-between gap-4 px-4 py-3.5 text-left transition-colors hover:bg-accent/50"
                >
                  <span className="min-w-0">
                    <span className="block text-[11px] font-semibold uppercase tracking-wide text-primary">{item.category}</span>
                    <span className="mt-0.5 block text-sm font-semibold text-foreground">{item.question}</span>
                  </span>
                  <ChevronDownIcon className={`size-4 shrink-0 text-muted-foreground transition-transform ${open ? 'rotate-180' : ''}`} />
                </button>
                {open ? (
                  <div className="border-t border-border px-4 py-3 text-sm leading-relaxed text-muted-foreground">
                    {item.answer}
                  </div>
                ) : null}
              </div>
            )
          })}
        </div>
      )}

      <div className="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-border bg-card p-5">
        <div>
          <h2 className="text-sm font-semibold text-foreground">Still need help?</h2>
          <p className="mt-1 text-sm text-muted-foreground">Create a support ticket and we will follow up.</p>
        </div>
        <Link to="/support" className="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-opacity hover:opacity-90">
          Open support tickets
        </Link>
      </div>
    </div>
  )
}
