import { createFileRoute } from '@tanstack/react-router';
import { StockDocumentPage } from '../../features/erp/StockDocumentPage';

export const Route = createFileRoute('/erp/delivery-notes')({
  component: () => <StockDocumentPage kind="delivery_note" />,
});
