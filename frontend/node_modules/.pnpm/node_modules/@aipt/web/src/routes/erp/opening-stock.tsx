import { createFileRoute } from '@tanstack/react-router';
import { StockDocumentPage } from '../../features/erp/StockDocumentPage';

export const Route = createFileRoute('/erp/opening-stock')({
  component: () => <StockDocumentPage kind="opening_stock" />,
});
