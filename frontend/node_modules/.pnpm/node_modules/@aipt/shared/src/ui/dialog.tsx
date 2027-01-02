import { Dialog } from '@base-ui-components/react/dialog';
import type { ReactNode } from 'react';
import { dialogZIndex, useDialogLayer } from './use-dialog-layer';

interface ModalProps {
  isOpen: boolean;
  onClose: () => void;
  title?: string;
  description?: string;
  children: ReactNode;
  /** Show a built-in Cancel footer. Forms should keep this off and render their own actions. */
  showCancel?: boolean;
}

/**
 * shadcn-style Dialog built on Base UI Dialog.
 */
export function Modal({ isOpen, onClose, title, description, children, showCancel = false }: ModalProps) {
  const layer = useDialogLayer(isOpen);
  const zIndex = dialogZIndex(layer);

  return (
    <Dialog.Root open={isOpen} onOpenChange={(open) => { if (!open) onClose(); }}>
      <Dialog.Portal>
        <Dialog.Backdrop
          style={{
            position: 'fixed',
            inset: 0,
            background: 'rgba(2, 6, 23, 0.6)',
            zIndex: zIndex.backdrop,
            backdropFilter: 'blur(2px)',
          }}
        />
        <Dialog.Popup
          style={{
            position: 'fixed',
            top: '50%',
            left: '50%',
            transform: 'translate(-50%, -50%)',
            background: 'var(--card, #fff)',
            color: 'var(--card-foreground, #111827)',
            borderRadius: '0.75rem',
            width: 'min(92vw, 620px)',
            maxHeight: '90vh',
            overflow: 'auto',
            boxShadow: '0 25px 50px -12px rgba(0,0,0,0.35)',
            padding: '1.5rem',
            display: 'flex',
            flexDirection: 'column',
            gap: '1rem',
            border: '1px solid var(--border, #e5e7eb)',
            zIndex: zIndex.popup,
          }}
        >
          {(title || description) && (
            <div style={{ display: 'flex', alignItems: 'flex-start', justifyContent: 'space-between', gap: '1rem' }}>
              <div style={{ minWidth: 0 }}>
                {title && (
                  <Dialog.Title style={{ fontWeight: 700, fontSize: '1.125rem', color: 'var(--foreground, #111827)', margin: 0 }}>
                    {title}
                  </Dialog.Title>
                )}
                {description && (
                  <Dialog.Description style={{ margin: '0.25rem 0 0', color: 'var(--muted-foreground, #6b7280)', fontSize: '0.875rem' }}>
                    {description}
                  </Dialog.Description>
                )}
              </div>
              <Dialog.Close
                aria-label="Close dialog"
                style={{
                  border: '1px solid var(--border, #e5e7eb)',
                  background: 'var(--muted, #f3f4f6)',
                  color: 'var(--foreground, #111827)',
                  borderRadius: '8px',
                  padding: '0.3rem 0.55rem',
                  cursor: 'pointer',
                  flexShrink: 0,
                }}
              >
                ✕
              </Dialog.Close>
            </div>
          )}
          {children}
          {showCancel && (
            <div style={{ marginTop: '0.25rem', display: 'flex', justifyContent: 'flex-end', gap: '0.5rem' }}>
              <Dialog.Close
                style={{
                  padding: '0.5rem 1rem',
                  border: '1px solid var(--border, #e5e7eb)',
                  borderRadius: '0.375rem',
                  background: 'var(--background, #fff)',
                  cursor: 'pointer',
                  color: 'var(--foreground, #374151)',
                }}
              >
                Cancel
              </Dialog.Close>
            </div>
          )}
        </Dialog.Popup>
      </Dialog.Portal>
    </Dialog.Root>
  );
}

export { Modal as Dialog };
