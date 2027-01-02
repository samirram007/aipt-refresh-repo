import { useState } from 'react';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { API, Modal, SelectSheet, toast, type DocumentShare } from '@aipt/shared';
import { documentSharesQueryOptions } from './queries';

interface ShareDocumentModalProps {
  isOpen: boolean;
  onClose: () => void;
  documentId: string;
  documentTitle?: string;
}

const ACCESS_LEVELS = [
  { value: 'view', label: 'View' },
  { value: 'edit', label: 'Edit' },
  { value: 'manage', label: 'Manage' },
];

function apiErrorMessage(err: any): string {
  const data = err?.response?.data;
  if (data?.errors && typeof data.errors === 'object') {
    const first = Object.values(data.errors)[0];
    if (Array.isArray(first) && first.length) return String(first[0]);
  }
  return data?.message ?? 'Something went wrong.';
}

export function ShareDocumentModal({ isOpen, onClose, documentId, documentTitle }: ShareDocumentModalProps) {
  const queryClient = useQueryClient();
  const [userId, setUserId] = useState('');
  const [accessLevel, setAccessLevel] = useState('view');
  const [serverError, setServerError] = useState('');

  const { data, isLoading, error } = useQuery({
    ...documentSharesQueryOptions(documentId),
    enabled: isOpen && !!documentId && !!localStorage.getItem('token'),
  });
  const shares: DocumentShare[] = (data as any)?.data ?? [];

  const invalidate = () => {
    queryClient.invalidateQueries({ queryKey: ['documents'] });
  };

  const addMutation = useMutation({
    mutationFn: () => API.documents.shares.add(documentId, { userId, accessLevel }),
    onSuccess: () => {
      setUserId('');
      setAccessLevel('view');
      setServerError('');
      invalidate();
      toast.success('Document shared');
    },
    onError: (err) => setServerError(apiErrorMessage(err)),
  });

  const updateMutation = useMutation({
    mutationFn: ({ targetUserId, nextAccessLevel }: { targetUserId: string; nextAccessLevel: string }) =>
      API.documents.shares.update(documentId, targetUserId, { accessLevel: nextAccessLevel }),
    onSuccess: () => {
      invalidate();
      toast.success('Share updated');
    },
    onError: (err) => toast.error('Update failed', apiErrorMessage(err)),
  });

  const removeMutation = useMutation({
    mutationFn: (targetUserId: string) => API.documents.shares.remove(documentId, targetUserId),
    onSuccess: () => {
      invalidate();
      toast.success('Share removed');
    },
    onError: (err) => toast.error('Remove failed', apiErrorMessage(err)),
  });

  return (
    <Modal
      isOpen={isOpen}
      onClose={onClose}
      title={documentTitle ? `Share “${documentTitle}”` : 'Share Document'}
      showCancel
    >
      <div style={{ display: 'flex', flexDirection: 'column', gap: '1rem' }}>
        <form
          onSubmit={(e) => {
            e.preventDefault();
            if (!userId) {
              setServerError('Select a user to share with.');
              return;
            }
            addMutation.mutate();
          }}
          style={{ display: 'flex', flexDirection: 'column', gap: '0.5rem' }}
        >
          <SelectSheet
            value={userId}
            onChange={setUserId}
            title="Select user"
            description="Search users in your tenant"
            placeholder="Select a user…"
            options={[]}
            onSearch={async (query) => {
              const response = await API.documents.shareableUsers(query);
              return (response.data ?? []).map((user) => ({
                value: user.id,
                label: user.name,
                description: `${user.email} · ${user.role}`,
              }));
            }}
          />
          <div style={{ display: 'grid', gridTemplateColumns: '1fr auto', gap: '0.5rem' }}>
            <SelectSheet
              value={accessLevel}
              onChange={setAccessLevel}
              title="Access level"
              options={ACCESS_LEVELS}
              placeholder="Access level"
            />
            <button type="submit" disabled={addMutation.isPending} style={btn}>
              {addMutation.isPending ? 'Sharing…' : 'Share'}
            </button>
          </div>
          {serverError && <div style={{ color: '#b91c1c', fontSize: '0.875rem' }}>{serverError}</div>}
        </form>

        <div>
          <h3 style={{ margin: '0 0 0.5rem', fontSize: '0.9rem' }}>People with access</h3>
          {isLoading && <div style={{ color: '#6b7280', fontSize: '0.875rem' }}>Loading shares…</div>}
          {error && <div style={{ color: '#b91c1c', fontSize: '0.875rem' }}>{apiErrorMessage(error)}</div>}
          {!isLoading && !error && shares.length === 0 && (
            <div style={{ color: '#6b7280', fontSize: '0.875rem' }}>
              This document is not shared yet. Only you and admins can see it.
            </div>
          )}
          <div style={{ display: 'flex', flexDirection: 'column', gap: '0.5rem' }}>
            {shares.map((share) => (
              <div
                key={share.id}
                style={{
                  display: 'flex',
                  alignItems: 'center',
                  justifyContent: 'space-between',
                  gap: '0.5rem',
                  padding: '0.5rem 0.75rem',
                  border: '1px solid #e5e7eb',
                  borderRadius: '6px',
                }}
              >
                <div style={{ minWidth: 0 }}>
                  <div style={{ fontWeight: 600, fontSize: '0.875rem' }}>{share.userName ?? share.userId}</div>
                  <div style={{ color: '#6b7280', fontSize: '0.75rem' }}>{share.userEmail ?? ''}</div>
                </div>
                <div style={{ display: 'flex', alignItems: 'center', gap: '0.35rem' }}>
                  <select
                    value={share.accessLevel}
                    onChange={(e) =>
                      updateMutation.mutate({ targetUserId: share.userId, nextAccessLevel: e.target.value })
                    }
                    style={{ padding: '0.35rem', border: '1px solid #d1d5db', borderRadius: '4px' }}
                  >
                    {ACCESS_LEVELS.map((level) => (
                      <option key={level.value} value={level.value}>
                        {level.label}
                      </option>
                    ))}
                  </select>
                  <button
                    type="button"
                    onClick={() => removeMutation.mutate(share.userId)}
                    disabled={removeMutation.isPending}
                    style={btnDanger}
                  >
                    Remove
                  </button>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>
    </Modal>
  );
}

const btn = { padding: '0.5rem 1rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', cursor: 'pointer' } as const;
const btnDanger = { padding: '0.35rem 0.6rem', background: '#b91c1c', color: 'white', border: 'none', borderRadius: '4px', cursor: 'pointer', fontSize: '0.75rem' } as const;
