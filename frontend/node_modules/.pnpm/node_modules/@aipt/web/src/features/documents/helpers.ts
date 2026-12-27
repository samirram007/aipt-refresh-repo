import { API, toast, type Document } from '@aipt/shared';

export const DOCUMENT_STATUS_COLORS: Record<string, 'default' | 'success' | 'warning' | 'danger' | 'info' | 'primary'> = {
  draft: 'default',
  in_review: 'warning',
  approved: 'info',
  published: 'success',
  archived: 'danger',
};

export function formatFileSize(bytes: number | null): string {
  if (!bytes) return '—';
  if (bytes < 1024) return `${bytes} B`;
  if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
  return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
}

export function formatDate(value: string | null): string {
  if (!value) return '—';
  return new Date(value).toLocaleString();
}

export async function downloadDocumentFile(document: Document): Promise<void> {
  try {
    const blob = await API.documents.download(document.id);
    const url = URL.createObjectURL(blob);
    const anchor = window.document.createElement('a');
    anchor.href = url;
    anchor.download = document.fileName ?? 'document';
    window.document.body.appendChild(anchor);
    anchor.click();
    anchor.remove();
    URL.revokeObjectURL(url);
  } catch {
    toast.error('Download failed', 'The file could not be downloaded.');
  }
}
