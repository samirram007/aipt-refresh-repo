import { Dialog } from '@base-ui-components/react/dialog';
import type { ReactNode } from 'react';

interface ModalProps {
  isOpen: boolean;
  onClose: () => void;
  title?: string;
  description?: string;
  children: ReactNode;
}

/**
 * shadcn-style Dialog built on Base UI Dialog.
 */
export function Modal({ isOpen, onClose, title, description, children }: ModalProps) {
  return (
    <Dialog.Root open={isOpen} onOpenChange={(open) => { if (!open) onClose(); }}>
      <Dialog.Portal>
        <Dialog.Backdrop
          style={{
            position: 'fixed',
            inset: 0,
            background: 'rgba(0,0,0,0.45)',
            zIndex: 50,
            backdropFilter: 'blur(2px)',
          }}
        />
        <Dialog.Popup
          style={{
            position: 'fixed',
            top: '50%',
            left: '50%',
            transform: 'translate(-50%, -50%)',
            background: '#fff',
            borderRadius: '0.5rem',
            width: 'min(92vw, 600px)',
            maxHeight: '90vh',
            overflow: 'auto',
            boxShadow: '0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04)',
            padding: '1.5rem',
            display: 'flex',
            flexDirection: 'column',
            gap: '1rem',
            border: '1px solid #e5e7eb',
            zIndex: 51,
          }}
        >
          {title && (
            <Dialog.Title style={{ fontWeight: 700, fontSize: '1.125rem', color: '#111827', margin: 0 }}>
              {title}
            </Dialog.Title>
          )}
          {description && (
            <Dialog.Description style={{ margin: 0, color: '#6b7280', fontSize: '0.875rem' }}>
              {description}
            </Dialog.Description>
          )}
          {children}
          <div style={{ marginTop: '0.25rem', display: 'flex', justifyContent: 'flex-end', gap: '0.5rem' }}>
            <Dialog.Close
              style={{
                padding: '0.5rem 1rem',
                border: '1px solid #e5e7eb',
                borderRadius: '0.375rem',
                background: '#fff',
                cursor: 'pointer',
                color: '#374151',
              }}
            >
              Cancel
            </Dialog.Close>
          </div>
        </Dialog.Popup>
      </Dialog.Portal>
    </Dialog.Root>
  );
}

export { Modal as Dialog };
