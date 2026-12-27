import { Dialog } from '@base-ui-components/react/dialog';
import type { ReactNode } from 'react';

interface SheetProps {
  open: boolean;
  onOpenChange: (open: boolean) => void;
  title?: string;
  description?: string;
  side?: 'left' | 'right';
  children: ReactNode;
}

/**
 * shadcn-style Sheet built on Base UI Dialog.
 */
export function Sheet({ open, onOpenChange, title, description, side = 'right', children }: SheetProps) {
  return (
    <Dialog.Root open={open} onOpenChange={onOpenChange}>
      <Dialog.Portal>
        <Dialog.Backdrop
          style={{
            position: 'fixed',
            inset: 0,
            background: 'rgba(0,0,0,0.4)',
            zIndex: 70,
          }}
        />
        <Dialog.Popup
          style={{
            position: 'fixed',
            top: 0,
            bottom: 0,
            [side]: 0,
            width: 'min(92vw, 440px)',
            background: '#fff',
            zIndex: 71,
            boxShadow: side === 'right' ? '-12px 0 32px rgba(0,0,0,0.12)' : '12px 0 32px rgba(0,0,0,0.12)',
            display: 'flex',
            flexDirection: 'column',
            padding: '1.25rem',
            gap: '1rem',
          }}
        >
          <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'flex-start', gap: '1rem' }}>
            <div>
              {title && (
                <Dialog.Title style={{ margin: 0, fontSize: '1.05rem', fontWeight: 700, color: '#111827' }}>
                  {title}
                </Dialog.Title>
              )}
              {description && (
                <Dialog.Description style={{ margin: '0.25rem 0 0', fontSize: '0.825rem', color: '#6b7280' }}>
                  {description}
                </Dialog.Description>
              )}
            </div>
            <Dialog.Close
              aria-label="Close sheet"
              style={{ border: 'none', background: '#f3f4f6', borderRadius: '6px', padding: '0.35rem 0.6rem', cursor: 'pointer' }}
            >
              ✕
            </Dialog.Close>
          </div>
          <div style={{ flex: 1, overflowY: 'auto', display: 'flex', flexDirection: 'column', gap: '0.75rem' }}>
            {children}
          </div>
        </Dialog.Popup>
      </Dialog.Portal>
    </Dialog.Root>
  );
}
