import { createFileRoute } from '@tanstack/react-router';
import { StockDocumentPage } from '../../features/erp/StockDocumentPage';

export const Route = createFileRoute('/erp/receipt-notes')({
  component: () => <StockDocumentPage kind="receipt_note" />,
});
