import type { ComponentProps } from 'react'
import { Label } from '@/components/shadcn/ui/label'
import {
  SidebarGroup,
  SidebarGroupContent,
  SidebarInput,
} from '@/components/shadcn/ui/sidebar'
import { SearchIcon } from '@aipt/shared/ui/icons'

interface SearchFormProps extends Omit<ComponentProps<'form'>, 'onChange'> {
  value: string
  onValueChange: (value: string) => void
}

export function SearchForm({ value, onValueChange, onSubmit, ...props }: SearchFormProps) {
  return (
    <form
      {...props}
      onSubmit={(event) => {
        onSubmit?.(event)
        event.preventDefault()
      }}
    >
      <SidebarGroup className="py-0">
        <SidebarGroupContent className="relative">
          <Label htmlFor="sidebar-search" className="sr-only">
            Search navigation
          </Label>
          <SidebarInput
            id="sidebar-search"
            type="search"
            value={value}
            onChange={(event) => onValueChange(event.target.value)}
            placeholder="Search navigation..."
            className="pl-8"
          />
          <SearchIcon className="pointer-events-none absolute top-1/2 left-2 size-4 -translate-y-1/2 opacity-50 select-none" />
        </SidebarGroupContent>
      </SidebarGroup>
    </form>
  )
}
