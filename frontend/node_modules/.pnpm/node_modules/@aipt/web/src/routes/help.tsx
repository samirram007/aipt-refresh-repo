import { createFileRoute, Link } from '@tanstack/react-router'
import {
  BookOpenIcon,
  FileTextIcon,
  HelpCircleIcon,
  KeyboardIcon,
  LifeBuoyIcon,
  SettingsIcon,
  UserIcon,
} from '@aipt/shared/ui/icons'

export const Route = createFileRoute('/help')({
  component: HelpCenterPage,
})

const GUIDES = [
  {
    to: '/faqs' as const,
    title: 'FAQs',
    description: 'Quick answers about accounts, documents and stock vouchers.',
    icon: HelpCircleIcon,
  },
  {
    to: '/support' as const,
    title: 'Support Tickets',
    description: 'Create and track tickets for issues that need support help.',
    icon: LifeBuoyIcon,
  },
  {
    to: '/documents' as const,
    title: 'Documents',
    description: 'Store, share, download and find your workspace documents.',
    icon: FileTextIcon,
  },
  {
    to: '/profile' as const,
    title: 'Profile',
    description: 'Update your name, email and password.',
    icon: UserIcon,
  },
  {
    to: '/settings' as const,
    title: 'Settings',
    description: 'Change theme, check workspace details and shortcuts.',
    icon: SettingsIcon,
  },
  {
    to: '/erp' as const,
    title: 'ERP Overview',
    description: 'Open the ERP workspace and stock modules.',
    icon: BookOpenIcon,
  },
]

const SHORTCUTS = [
  ['Search modules', 'Ctrl / Cmd + K'],
  ['Open calculator', 'Ctrl + M'],
  ['Open settings', 'Ctrl / Cmd + S'],
  ['Open profile', 'Ctrl / Cmd + Shift + P'],
  ['Change background', 'Ctrl / Cmd + Shift + B'],
  ['Change password', 'Ctrl / Cmd + Shift + D'],
  ['Log out', 'Ctrl / Cmd + Shift + Q'],
]

function HelpCenterPage() {
  return (
    <div className="mx-auto max-w-5xl space-y-6">
      <div className="flex flex-wrap items-start justify-between gap-3">
        <div>
          <h1 className="flex items-center gap-2 text-2xl font-semibold tracking-tight text-foreground">
            <BookOpenIcon className="size-5 text-primary" />
            Help Center
          </h1>
          <p className="mt-1 text-sm text-muted-foreground">
            Guides, shortcuts and links to get help in the workspace.
          </p>
        </div>
        <Link
          to="/support"
          className="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-opacity hover:opacity-90"
        >
          Contact support
        </Link>
      </div>

      <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        {GUIDES.map((guide) => {
          const Icon = guide.icon
          return (
            <Link
              key={guide.to}
              to={guide.to}
              className="group rounded-2xl border border-border bg-card p-5 transition-colors hover:border-primary/50 hover:bg-accent/40"
            >
              <div className="flex size-10 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <Icon className="size-5" />
              </div>
              <h2 className="mt-3 text-sm font-semibold text-foreground group-hover:text-primary">{guide.title}</h2>
              <p className="mt-1 text-xs leading-relaxed text-muted-foreground">{guide.description}</p>
            </Link>
          )
        })}
      </div>

      <div className="grid gap-5 lg:grid-cols-5">
        <section className="rounded-2xl border border-border bg-card p-5 lg:col-span-3">
          <div className="flex items-center gap-3">
            <div className="flex size-9 items-center justify-center rounded-lg bg-primary/10 text-primary">
              <KeyboardIcon className="size-4" />
            </div>
            <div>
              <h2 className="text-sm font-semibold text-foreground">Keyboard shortcuts</h2>
              <p className="text-xs text-muted-foreground">Move faster around the workspace.</p>
            </div>
          </div>
          <div className="mt-4 space-y-2 text-xs">
            {SHORTCUTS.map(([label, keys]) => (
              <div key={label} className="flex items-center justify-between gap-3 rounded-lg border border-border bg-background/60 px-3 py-2">
                <span className="text-muted-foreground">{label}</span>
                <kbd className="rounded border border-border bg-muted px-2 py-0.5 font-medium text-foreground">{keys}</kbd>
              </div>
            ))}
          </div>
        </section>

        <section className="rounded-2xl border border-border bg-card p-5 lg:col-span-2">
          <h2 className="text-sm font-semibold text-foreground">Need more help?</h2>
          <p className="mt-2 text-sm leading-relaxed text-muted-foreground">
            Check the FAQs first. If you still need help, create a support ticket with the page name and steps to reproduce the issue.
          </p>
          <div className="mt-4 flex flex-col gap-2">
            <Link
              to="/faqs"
              className="rounded-lg border border-border bg-background px-3 py-2 text-center text-sm font-medium text-foreground transition-colors hover:bg-accent"
            >
              Browse FAQs
            </Link>
            <Link
              to="/support"
              className="rounded-lg bg-primary px-3 py-2 text-center text-sm font-medium text-primary-foreground transition-opacity hover:opacity-90"
            >
              Create a support ticket
            </Link>
          </div>
        </section>
      </div>
    </div>
  )
}
