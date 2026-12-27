import { z } from 'zod';

export const LeadStatusSchema = z.enum(['new', 'contacted', 'qualified', 'unqualified', 'converted', 'lost']);
export type LeadStatus = z.infer<typeof LeadStatusSchema>;

export const LeadSchema = z
  .object({
    id: z.string(),
    first_name: z.string(),
    last_name: z.string().nullable().optional(),
    email: z.string().nullable().optional(),
    phone: z.string().nullable().optional(),
    company: z.string().nullable().optional(),
    status: z.string(),
    source: z.string().nullable().optional(),
    score: z.number().nullable().optional(),
    value: z.union([z.number(), z.string()]).nullable().optional(),
    notes: z.string().nullable().optional(),
    created_at: z.string().nullable().optional(),
  })
  .passthrough();
export type Lead = z.infer<typeof LeadSchema>;

export const LeadCreateSchema = z.object({
  first_name: z.string().trim().min(1, 'First name is required').max(255),
  last_name: z.string().trim().min(1, 'Last name is required').max(255),
  company: z.string().trim().min(1, 'Company is required').max(255),
  email: z.string().trim().email('Invalid email').optional().or(z.literal('')),
  phone: z.string().trim().max(50).optional(),
  status: LeadStatusSchema.optional(),
  source: z.string().trim().max(100).optional(),
  value: z.coerce.number().min(0).optional(),
  notes: z.string().optional(),
});
export type LeadCreateInput = z.infer<typeof LeadCreateSchema>;

export const ContactSchema = z
  .object({
    id: z.string(),
    first_name: z.string(),
    last_name: z.string().nullable().optional(),
    email: z.string().nullable().optional(),
    phone: z.string().nullable().optional(),
    company: z.string().nullable().optional(),
    designation: z.string().nullable().optional(),
    type: z.string().nullable().optional(),
    notes: z.string().nullable().optional(),
    created_at: z.string().nullable().optional(),
  })
  .passthrough();
export type Contact = z.infer<typeof ContactSchema>;

export const ContactCreateSchema = z.object({
  first_name: z.string().trim().min(1, 'First name is required').max(255),
  last_name: z.string().trim().min(1, 'Last name is required').max(255),
  email: z.string().trim().email('Invalid email').optional().or(z.literal('')),
  phone: z.string().trim().max(50).optional(),
  company: z.string().trim().max(255).optional(),
  designation: z.string().trim().max(255).optional(),
  type: z.string().trim().max(50).optional(),
  notes: z.string().optional(),
});
export type ContactCreateInput = z.infer<typeof ContactCreateSchema>;

export const OpportunitySchema = z
  .object({
    id: z.string(),
    name: z.string().nullable().optional(),
    title: z.string().nullable().optional(),
    stage: z.string().nullable().optional(),
    status: z.string().nullable().optional(),
    amount: z.union([z.number(), z.string()]).nullable().optional(),
    expected_close_date: z.string().nullable().optional(),
    customer_id: z.string().nullable().optional(),
    created_at: z.string().nullable().optional(),
  })
  .passthrough();
export type Opportunity = z.infer<typeof OpportunitySchema>;

export const OpportunityCreateSchema = z.object({
  name: z.string().trim().min(1, 'Name is required').max(255),
  stage: z.string().trim().max(50).optional(),
  amount: z.coerce.number().min(0).optional(),
  expected_close_date: z.string().optional(),
  customer_id: z.string().optional(),
});
export type OpportunityCreateInput = z.infer<typeof OpportunityCreateSchema>;

export const QuotationSchema = z
  .object({
    id: z.string(),
    quotation_no: z.string().nullable().optional(),
    status: z.string().nullable().optional(),
    total_amount: z.union([z.number(), z.string()]).nullable().optional(),
    customer_id: z.string().nullable().optional(),
    created_at: z.string().nullable().optional(),
  })
  .passthrough();
export type Quotation = z.infer<typeof QuotationSchema>;

export const ActivitySchema = z
  .object({
    id: z.string(),
    subject: z.string().nullable().optional(),
    type: z.string().nullable().optional(),
    status: z.string().nullable().optional(),
    due_at: z.string().nullable().optional(),
    created_at: z.string().nullable().optional(),
  })
  .passthrough();
export type Activity = z.infer<typeof ActivitySchema>;

export const ActivityCreateSchema = z.object({
  subject: z.string().trim().min(1, 'Subject is required').max(255),
  type: z.string().trim().max(50).optional(),
  due_at: z.string().optional(),
  notes: z.string().optional(),
});
export type ActivityCreateInput = z.infer<typeof ActivityCreateSchema>;
