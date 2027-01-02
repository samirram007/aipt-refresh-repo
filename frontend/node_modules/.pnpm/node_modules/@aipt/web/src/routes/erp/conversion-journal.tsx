import { createFileRoute } from '@tanstack/react-router';
import { StockDocumentPage } from '../../features/erp/StockDocumentPage';

export const Route = createFileRoute('/erp/conversion-journal')({
  component: () => <StockDocumentPage kind="conversion_journal" />,
});
