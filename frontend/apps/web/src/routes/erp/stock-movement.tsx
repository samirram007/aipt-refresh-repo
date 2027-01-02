import { createFileRoute } from '@tanstack/react-router';
import { StockMovementPage } from '../../features/erp/StockDocumentPage';

export const Route = createFileRoute('/erp/stock-movement')({
  component: StockMovementPage,
});
