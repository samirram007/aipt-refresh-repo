import { createErpClient } from '@aipt/erp';
import { createCrmClient } from '@aipt/crm';
import { api } from '@aipt/shared';

export const erpApi = createErpClient(api);
export const crmApi = createCrmClient(api);
