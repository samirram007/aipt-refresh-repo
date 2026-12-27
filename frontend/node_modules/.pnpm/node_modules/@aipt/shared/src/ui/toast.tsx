import { Toast } from '@base-ui-components/react/toast';

export const toastManager = Toast.createToastManager();

type ToastKind = 'success' | 'error' | 'info';

function show(kind: ToastKind, title: string, description?: string) {
  return toastManager.add({ title, description, type: kind });
}

/**
 * Global toast helper backed by Base UI Toast.
 */
export const toast = {
  success: (title: string, description?: string) => show('success', title, description),
  error: (title: string, description?: string) => show('error', title, description),
  info: (title: string, description?: string) => show('info', title, description),
  close: (id: string) => toastManager.close(id),
};

export function Toaster({ children }: { children?: React.ReactNode }) {
  return (
    <Toast.Provider toastManager={toastManager} timeout={5000} limit={4}>
      {children}
      <Toast.Portal>
        <Toast.Viewport
          style={{
            position: 'fixed',
            bottom: '1rem',
            right: '1rem',
            zIndex: 100,
            display: 'flex',
            flexDirection: 'column',
            gap: '0.5rem',
            width: 'min(92vw, 360px)',
            outline: 'none',
          }}
        >
          <ToastList />
        </Toast.Viewport>
      </Toast.Portal>
    </Toast.Provider>
  );
}

function ToastList() {
  const { toasts } = Toast.useToastManager();

  return (
    <>
      {toasts.map((item: any) => {
        const color =
          item.type === 'success' ? '#166534' :
          item.type === 'error' ? '#991b1b' : '#1e3a8a';
        const bg =
          item.type === 'success' ? '#dcfce7' :
          item.type === 'error' ? '#fee2e2' : '#dbeafe';

        return (
          <Toast.Root
            key={item.id}
            toast={item}
            style={{
              background: '#fff',
              border: `1px solid ${bg}`,
              borderLeft: `4px solid ${color}`,
              borderRadius: '8px',
              padding: '0.75rem 0.875rem',
              boxShadow: '0 10px 24px rgba(0,0,0,0.12)',
              display: 'flex',
              justifyContent: 'space-between',
              alignItems: 'flex-start',
              gap: '0.5rem',
            }}
          >
            <div>
              <Toast.Title style={{ fontWeight: 600, color, fontSize: '0.9rem' }}>
                {item.title}
              </Toast.Title>
              {item.description && (
                <Toast.Description style={{ marginTop: '0.15rem', fontSize: '0.8rem', color: '#4b5563' }}>
                  {item.description}
                </Toast.Description>
              )}
            </div>
            <Toast.Close
              aria-label="Close toast"
              style={{ border: 'none', background: 'transparent', cursor: 'pointer', color: '#6b7280' }}
            >
              ✕
            </Toast.Close>
          </Toast.Root>
        );
      })}
    </>
  );
}
