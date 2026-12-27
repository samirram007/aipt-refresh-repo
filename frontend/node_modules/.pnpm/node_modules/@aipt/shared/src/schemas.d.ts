import { z } from 'zod';
export declare const LoginSchema: z.ZodObject<{
    email: z.ZodString;
    password: z.ZodString;
}, z.core.$strip>;
export declare const RegisterSchema: z.ZodObject<{
    name: z.ZodString;
    email: z.ZodString;
    password: z.ZodString;
    passwordConfirmation: z.ZodString;
    organizationName: z.ZodString;
    organizationSlug: z.ZodString;
    fiscalYear: z.ZodCoercedNumber<unknown>;
    domain: z.ZodNullable<z.ZodOptional<z.ZodString>>;
}, z.core.$strip>;
export declare const DOCUMENT_TYPES: readonly ['general', 'invoice', 'quotation', 'purchase_order', 'contract', 'receipt', 'voucher', 'report', 'other'];
export declare const DOCUMENT_STATUSES: readonly ['draft', 'in_review', 'approved', 'published', 'archived'];
export declare const DocumentSchema: z.ZodObject<{
    title: z.ZodString;
    content: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    documentType: z.ZodDefault<z.ZodEnum<{
        contract: "contract";
        general: "general";
        invoice: "invoice";
        other: "other";
        purchase_order: "purchase_order";
        quotation: "quotation";
        receipt: "receipt";
        report: "report";
        voucher: "voucher";
    }>>;
    documentStatus: z.ZodDefault<z.ZodEnum<{
        approved: "approved";
        archived: "archived";
        draft: "draft";
        in_review: "in_review";
        published: "published";
    }>>;
    link: z.ZodNullable<z.ZodOptional<z.ZodUnion<[z.ZodString, z.ZodLiteral<"">]>>>;
    companyId: z.ZodNullable<z.ZodOptional<z.ZodString>>;
}, z.core.$strip>;
export declare const DocumentShareSchema: z.ZodObject<{
    userId: z.ZodString;
    accessLevel: z.ZodDefault<z.ZodEnum<{
        edit: "edit";
        manage: "manage";
        view: "view";
    }>>;
}, z.core.$strip>;
export declare const AccountSchema: z.ZodObject<{
    code: z.ZodString;
    name: z.ZodString;
    type: z.ZodEnum<{
        asset: "asset";
        equity: "equity";
        expense: "expense";
        liability: "liability";
        revenue: "revenue";
    }>;
    parent_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    description: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    is_active: z.ZodDefault<z.ZodBoolean>;
}, z.core.$strip>;
export declare const TransactionSchema: z.ZodObject<{
    reference: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    account_id: z.ZodString;
    amount: z.ZodCoercedNumber<unknown>;
    type: z.ZodEnum<{
        credit: "credit";
        debit: "debit";
    }>;
    description: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    transaction_date: z.ZodString;
    reference_number: z.ZodNullable<z.ZodOptional<z.ZodString>>;
}, z.core.$strip>;
export declare const InvoiceSchema: z.ZodObject<{
    invoice_number: z.ZodOptional<z.ZodString>;
    company_id: z.ZodString;
    customer_id: z.ZodString;
    sales_order_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    contact_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    status: z.ZodOptional<z.ZodEnum<{
        cancelled: "cancelled";
        draft: "draft";
        overdue: "overdue";
        paid: "paid";
        posted: "posted";
        sent: "sent";
    }>>;
    subtotal: z.ZodCoercedNumber<unknown>;
    tax_amount: z.ZodDefault<z.ZodCoercedNumber<unknown>>;
    total: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    issue_date: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    due_date: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    fiscal_year_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    notes: z.ZodNullable<z.ZodOptional<z.ZodString>>;
}, z.core.$strip>;
export declare const ContactSchema: z.ZodObject<{
    first_name: z.ZodString;
    last_name: z.ZodString;
    email: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    phone: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    company: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    designation: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    type: z.ZodDefault<z.ZodEnum<{
        both: "both";
        customer: "customer";
        vendor: "vendor";
    }>>;
    company_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    crm_organization_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    address: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    city: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    state: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    zip_code: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    country: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    notes: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    preferences: z.ZodNullable<z.ZodOptional<z.ZodRecord<z.ZodString, z.ZodAny>>>;
}, z.core.$strip>;
export declare const LeadSchema: z.ZodObject<{
    first_name: z.ZodString;
    last_name: z.ZodString;
    email: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    phone: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    company: z.ZodString;
    status: z.ZodDefault<z.ZodEnum<{
        contacted: "contacted";
        converted: "converted";
        lost: "lost";
        new: "new";
        qualified: "qualified";
        unqualified: "unqualified";
    }>>;
    source: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    score: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    value: z.ZodDefault<z.ZodCoercedNumber<unknown>>;
    notes: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    assigned_to: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    company_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
}, z.core.$strip>;
export declare const ConvertLeadSchema: z.ZodObject<{
    company_id: z.ZodString;
    customer_code: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    idempotency_key: z.ZodNullable<z.ZodOptional<z.ZodString>>;
}, z.core.$strip>;
export declare const OpportunitySchema: z.ZodObject<{
    name: z.ZodString;
    lead_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    contact_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    crm_organization_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    erp_customer_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    company_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    value: z.ZodDefault<z.ZodCoercedNumber<unknown>>;
    expected_close_date: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    sales_rep_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    stage: z.ZodOptional<z.ZodString>;
    probability: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    products: z.ZodNullable<z.ZodOptional<z.ZodArray<z.ZodRecord<z.ZodString, z.ZodAny>>>>;
    competitors: z.ZodNullable<z.ZodOptional<z.ZodArray<z.ZodRecord<z.ZodString, z.ZodAny>>>>;
    loss_reason: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    status: z.ZodOptional<z.ZodEnum<{
        lost: "lost";
        open: "open";
        qualified: "qualified";
        won: "won";
    }>>;
}, z.core.$strip>;
export declare const QuotationItemSchema: z.ZodObject<{
    product_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    description: z.ZodString;
    quantity: z.ZodCoercedNumber<unknown>;
    unit_price: z.ZodCoercedNumber<unknown>;
    discount_percent: z.ZodDefault<z.ZodCoercedNumber<unknown>>;
    tax_rate: z.ZodDefault<z.ZodCoercedNumber<unknown>>;
}, z.core.$strip>;
export declare const QuotationSchema: z.ZodObject<{
    quotation_number: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    company_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    opportunity_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    contact_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    lead_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    erp_customer_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    origin: z.ZodOptional<z.ZodEnum<{
        crm: "crm";
        erp: "erp";
    }>>;
    currency: z.ZodOptional<z.ZodString>;
    valid_until: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    terms_conditions: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    items: z.ZodArray<z.ZodObject<{
        product_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
        description: z.ZodString;
        quantity: z.ZodCoercedNumber<unknown>;
        unit_price: z.ZodCoercedNumber<unknown>;
        discount_percent: z.ZodDefault<z.ZodCoercedNumber<unknown>>;
        tax_rate: z.ZodDefault<z.ZodCoercedNumber<unknown>>;
    }, z.core.$strip>>;
}, z.core.$strip>;
export declare const SubmitOrderSchema: z.ZodObject<{
    company_id: z.ZodString;
    customer_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    quotation_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    fiscal_year_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    idempotency_key: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    notes: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    items: z.ZodOptional<z.ZodArray<z.ZodObject<{
        product_id: z.ZodString;
        quantity: z.ZodCoercedNumber<unknown>;
        unit_price: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
        discount_percent: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
        tax_rate: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
        description: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    }, z.core.$strip>>>;
}, z.core.$strip>;
export declare const ActivitySchema: z.ZodObject<{
    type: z.ZodEnum<{
        call: "call";
        email: "email";
        follow_up: "follow_up";
        meeting: "meeting";
        note: "note";
        task: "task";
    }>;
    subject: z.ZodString;
    description: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    due_at: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    reminder_at: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    assigned_to: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    lead_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    contact_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    opportunity_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    erp_customer_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    company_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
}, z.core.$strip>;
export declare const CustomerSchema: z.ZodObject<{
    company_id: z.ZodString;
    name: z.ZodString;
    code: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    email: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    phone: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    tax_number: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    credit_limit: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    crm_contact_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
}, z.core.$strip>;
export declare const ProductSchema: z.ZodObject<{
    company_id: z.ZodString;
    sku: z.ZodString;
    name: z.ZodString;
    unit_price: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    tax_rate: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    is_service: z.ZodOptional<z.ZodBoolean>;
}, z.core.$strip>;
export declare const PaymentSchema: z.ZodObject<{
    company_id: z.ZodString;
    customer_id: z.ZodString;
    amount: z.ZodCoercedNumber<unknown>;
    method: z.ZodOptional<z.ZodString>;
    reference: z.ZodNullable<z.ZodOptional<z.ZodString>>;
}, z.core.$strip>;
export declare const FiscalYearSchema: z.ZodObject<{
    company_id: z.ZodString;
    name: z.ZodString;
    start_date: z.ZodString;
    end_date: z.ZodString;
    status: z.ZodOptional<z.ZodEnum<{
        closed: "closed";
        open: "open";
    }>>;
}, z.core.$strip>;
export declare const DealSchema: z.ZodObject<{
    name: z.ZodString;
    lead_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    contact_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    crm_organization_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    erp_customer_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    company_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    value: z.ZodDefault<z.ZodCoercedNumber<unknown>>;
    expected_close_date: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    sales_rep_id: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    stage: z.ZodOptional<z.ZodString>;
    probability: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    products: z.ZodNullable<z.ZodOptional<z.ZodArray<z.ZodRecord<z.ZodString, z.ZodAny>>>>;
    competitors: z.ZodNullable<z.ZodOptional<z.ZodArray<z.ZodRecord<z.ZodString, z.ZodAny>>>>;
    loss_reason: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    status: z.ZodOptional<z.ZodEnum<{
        lost: "lost";
        open: "open";
        qualified: "qualified";
        won: "won";
    }>>;
}, z.core.$strip>;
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
//# sourceMappingURL=schemas.d.ts.map