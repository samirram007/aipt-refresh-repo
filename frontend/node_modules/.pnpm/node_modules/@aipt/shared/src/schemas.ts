import { z } from 'zod';

const uuid = z.string().uuid('Must be a valid UUID');
const optionalUuid = uuid.optional().nullable();

export const LoginSchema = z.object({
  email: z.string().email('Invalid email address'),
  password: z.string().min(6, 'Password must be at least 6 characters'),
});

export const RegisterSchema = z.object({
  name: z.string().min(2, 'Name must be at least 2 characters'),
  email: z.string().email('Invalid email address'),
  password: z.string().min(6, 'Password must be at least 6 characters'),
  passwordConfirmation: z.string(),
  organizationName: z.string().min(2, 'Organization name must be at least 2 characters'),
  organizationSlug: z.string().min(2, 'Slug must be at least 2 characters').regex(/^[a-z0-9-]+$/, 'Use lowercase letters, numbers, and hyphens only'),
  fiscalYear: z.coerce.number().int().min(2000).max(2100),
  domain: z.string().max(253).optional().nullable(),
}).refine((data) => data.password === data.passwordConfirmation, {
  message: 'Passwords do not match',
  path: ['passwordConfirmation'],
});

export const DOCUMENT_TYPES = [
  'general', 'invoice', 'quotation', 'purchase_order', 'contract', 'receipt', 'voucher', 'report', 'other',
] as const;

export const DOCUMENT_STATUSES = ['draft', 'in_review', 'approved', 'published', 'archived'] as const;

export const DocumentSchema = z.object({
  title: z.string().min(1, 'Title is required').max(255),
  content: z.string().optional().nullable(),
  documentType: z.enum(DOCUMENT_TYPES).default('general'),
  documentStatus: z.enum(DOCUMENT_STATUSES).default('draft'),
  link: z.string().url('Must be a valid URL').or(z.literal('')).optional().nullable(),
  companyId: optionalUuid,
});

export const DocumentShareSchema = z.object({
  userId: uuid,
  accessLevel: z.enum(['view', 'edit', 'manage']).default('view'),
});

export const AccountSchema = z.object({
  code: z.string().min(1, 'Code is required').max(50),
  name: z.string().min(1, 'Account name is required').max(255),
  type: z.enum(['asset', 'liability', 'equity', 'revenue', 'expense']),
  parent_id: optionalUuid,
  description: z.string().optional().nullable(),
  is_active: z.boolean().default(true),
});

export const TransactionSchema = z.object({
  reference: z.string().optional().nullable(),
  account_id: uuid,
  amount: z.coerce.number(),
  type: z.enum(['debit', 'credit']),
  description: z.string().optional().nullable(),
  transaction_date: z.string().min(1, 'Date is required'),
  reference_number: z.string().optional().nullable(),
});

export const InvoiceSchema = z.object({
  invoice_number: z.string().min(1, 'Invoice number is required').max(100).optional(),
  company_id: uuid,
  customer_id: uuid,
  sales_order_id: optionalUuid,
  contact_id: optionalUuid,
  status: z.enum(['draft', 'posted', 'sent', 'paid', 'overdue', 'cancelled']).optional(),
  subtotal: z.coerce.number().nonnegative(),
  tax_amount: z.coerce.number().nonnegative().default(0),
  total: z.coerce.number().nonnegative().optional(),
  issue_date: z.string().optional().nullable(),
  due_date: z.string().optional().nullable(),
  fiscal_year_id: optionalUuid,
  notes: z.string().optional().nullable(),
});

export const ContactSchema = z.object({
  first_name: z.string().min(1, 'First name is required').max(255),
  last_name: z.string().min(1, 'Last name is required').max(255),
  email: z.string().email('Invalid email').max(255).optional().nullable(),
  phone: z.string().max(50).optional().nullable(),
  company: z.string().max(255).optional().nullable(),
  designation: z.string().max(100).optional().nullable(),
  type: z.enum(['customer', 'vendor', 'both']).default('customer'),
  company_id: optionalUuid,
  crm_organization_id: optionalUuid,
  address: z.string().optional().nullable(),
  city: z.string().max(100).optional().nullable(),
  state: z.string().max(100).optional().nullable(),
  zip_code: z.string().max(20).optional().nullable(),
  country: z.string().max(100).optional().nullable(),
  notes: z.string().optional().nullable(),
  preferences: z.record(z.string(), z.any()).optional().nullable(),
});

export const LeadSchema = z.object({
  first_name: z.string().min(1, 'First name is required').max(255),
  last_name: z.string().min(1, 'Last name is required').max(255),
  email: z.string().email('Invalid email').max(255).optional().nullable(),
  phone: z.string().max(50).optional().nullable(),
  company: z.string().min(1, 'Company is required').max(255),
  status: z.enum(['new', 'contacted', 'qualified', 'unqualified', 'converted', 'lost']).default('new'),
  source: z.string().max(100).optional().nullable(),
  score: z.coerce.number().int().min(0).max(100).optional(),
  value: z.coerce.number().nonnegative().default(0),
  notes: z.string().optional().nullable(),
  assigned_to: optionalUuid,
  company_id: optionalUuid,
});

export const ConvertLeadSchema = z.object({
  company_id: uuid,
  customer_code: z.string().max(50).optional().nullable(),
  idempotency_key: z.string().max(255).optional().nullable(),
});

export const OpportunitySchema = z.object({
  name: z.string().min(1, 'Name is required').max(255),
  lead_id: optionalUuid,
  contact_id: optionalUuid,
  crm_organization_id: optionalUuid,
  erp_customer_id: optionalUuid,
  company_id: optionalUuid,
  value: z.coerce.number().nonnegative().default(0),
  expected_close_date: z.string().optional().nullable(),
  sales_rep_id: optionalUuid,
  stage: z.string().max(100).optional(),
  probability: z.coerce.number().int().min(0).max(100).optional(),
  products: z.array(z.record(z.string(), z.any())).optional().nullable(),
  competitors: z.array(z.record(z.string(), z.any())).optional().nullable(),
  loss_reason: z.string().optional().nullable(),
  status: z.enum(['open', 'qualified', 'won', 'lost']).optional(),
});

export const QuotationItemSchema = z.object({
  product_id: optionalUuid,
  description: z.string().min(1, 'Description is required').max(255),
  quantity: z.coerce.number().positive('Quantity must be greater than zero'),
  unit_price: z.coerce.number().nonnegative('Unit price cannot be negative'),
  discount_percent: z.coerce.number().min(0).max(100).default(0),
  tax_rate: z.coerce.number().min(0).default(0),
});

export const QuotationSchema = z.object({
  quotation_number: z.string().max(100).optional().nullable(),
  company_id: optionalUuid,
  opportunity_id: optionalUuid,
  contact_id: optionalUuid,
  lead_id: optionalUuid,
  erp_customer_id: optionalUuid,
  origin: z.enum(['crm', 'erp']).optional(),
  currency: z.string().length(3).optional(),
  valid_until: z.string().optional().nullable(),
  terms_conditions: z.string().optional().nullable(),
  items: z.array(QuotationItemSchema).min(1, 'At least one item is required'),
});

export const SubmitOrderSchema = z.object({
  company_id: uuid,
  customer_id: optionalUuid,
  quotation_id: optionalUuid,
  fiscal_year_id: optionalUuid,
  idempotency_key: z.string().max(255).optional().nullable(),
  notes: z.string().optional().nullable(),
  items: z.array(z.object({
    product_id: uuid,
    quantity: z.coerce.number().positive(),
    unit_price: z.coerce.number().nonnegative().optional(),
    discount_percent: z.coerce.number().min(0).max(100).optional(),
    tax_rate: z.coerce.number().min(0).optional(),
    description: z.string().optional().nullable(),
  })).optional(),
});

export const ActivitySchema = z.object({
  type: z.enum(['call', 'meeting', 'email', 'task', 'follow_up', 'note']),
  subject: z.string().min(1, 'Subject is required').max(255),
  description: z.string().optional().nullable(),
  due_at: z.string().optional().nullable(),
  reminder_at: z.string().optional().nullable(),
  assigned_to: optionalUuid,
  lead_id: optionalUuid,
  contact_id: optionalUuid,
  opportunity_id: optionalUuid,
  erp_customer_id: optionalUuid,
  company_id: optionalUuid,
});

export const CustomerSchema = z.object({
  company_id: uuid,
  name: z.string().min(1, 'Name is required').max(255),
  code: z.string().max(50).optional().nullable(),
  email: z.string().email().max(255).optional().nullable(),
  phone: z.string().max(50).optional().nullable(),
  tax_number: z.string().max(100).optional().nullable(),
  credit_limit: z.coerce.number().nonnegative().optional(),
  crm_contact_id: optionalUuid,
});

export const ProductSchema = z.object({
  company_id: uuid,
  sku: z.string().min(1).max(100),
  name: z.string().min(1).max(255),
  unit_price: z.coerce.number().nonnegative().optional(),
  tax_rate: z.coerce.number().nonnegative().optional(),
  is_service: z.boolean().optional(),
});

export const PaymentSchema = z.object({
  company_id: uuid,
  customer_id: uuid,
  amount: z.coerce.number().positive(),
  method: z.string().max(50).optional(),
  reference: z.string().max(100).optional().nullable(),
});

export const FiscalYearSchema = z.object({
  company_id: uuid,
  name: z.string().min(1).max(100),
  start_date: z.string().min(1, 'Start date is required'),
  end_date: z.string().min(1, 'End date is required'),
  status: z.enum(['open', 'closed']).optional(),
});

// Backward-compatible alias: the old "deal" entity is now an opportunity.
export const DealSchema = OpportunitySchema;
export type DealFormValues = z.infer<typeof DealSchema>;
export type DocumentFormValues = z.infer<typeof DocumentSchema>;
export type DocumentShareFormValues = z.infer<typeof DocumentShareSchema>;

export type LoginFormValues = z.infer<typeof LoginSchema>;
export type RegisterFormValues = z.infer<typeof RegisterSchema>;
export type AccountFormValues = z.infer<typeof AccountSchema>;
export type TransactionFormValues = z.infer<typeof TransactionSchema>;
export type InvoiceFormValues = z.infer<typeof InvoiceSchema>;
export type ContactFormValues = z.infer<typeof ContactSchema>;
export type LeadFormValues = z.infer<typeof LeadSchema>;
export type ConvertLeadFormValues = z.infer<typeof ConvertLeadSchema>;
export type OpportunityFormValues = z.infer<typeof OpportunitySchema>;
export type QuotationFormValues = z.infer<typeof QuotationSchema>;
export type ActivityFormValues = z.infer<typeof ActivitySchema>;
export type CustomerFormValues = z.infer<typeof CustomerSchema>;
export type ProductFormValues = z.infer<typeof ProductSchema>;
export type PaymentFormValues = z.infer<typeof PaymentSchema>;
export type FiscalYearFormValues = z.infer<typeof FiscalYearSchema>;
