export type AccountType = 'asset' | 'liability' | 'equity' | 'revenue' | 'expense';
export interface Account {
    id: number;
    code: string;
    name: string;
    type: AccountType;
    parent_id: number | null;
    description: string | null;
    is_active: boolean;
    created_at: string;
    updated_at: string;
}
export interface Transaction {
    id: number;
    reference: string | null;
    account_id: number;
    amount: number;
    type: 'debit' | 'credit';
    description: string | null;
    transaction_date: string;
    reference_number: string | null;
    account?: Account;
}
export interface Invoice {
    id: number;
    invoice_number: string;
    contact_id: number | null;
    status: 'draft' | 'sent' | 'paid' | 'overdue' | 'cancelled';
    subtotal: number;
    tax_amount: number;
    total: number;
    issue_date: string | null;
    due_date: string | null;
    notes: string | null;
    contact?: Contact;
}
export interface Contact {
    id: number;
    first_name: string;
    last_name: string;
    email: string | null;
    phone: string | null;
    company: string | null;
    type: 'customer' | 'vendor' | 'both';
    address: string | null;
    city: string | null;
    state: string | null;
    zip_code: string | null;
    country: string | null;
    notes: string | null;
}
export interface Lead {
    id: number;
    first_name: string;
    last_name: string;
    email: string | null;
    phone: string | null;
    company: string | null;
    status: 'new' | 'contacted' | 'qualified' | 'proposal' | 'negotiation' | 'closed_won' | 'closed_lost';
    source: string | null;
    value: number;
    notes: string | null;
    assigned_to: string | null;
    created_at: string;
}
export interface Deal {
    id: number;
    title: string;
    contact_id: number | null;
    value: number;
    stage: 'prospecting' | 'qualification' | 'needs_analysis' | 'proposal' | 'negotiation' | 'closed_won' | 'closed_lost';
    expected_close_date: string | null;
    description: string | null;
    contact?: Contact;
    created_at: string;
}
export interface PipelineStage {
    id: string;
    name: string;
    color: string;
    order: number;
}
export interface Activity {
    id: number;
    subject: string;
    type: 'call' | 'meeting' | 'email' | 'task' | 'follow-up';
    status: 'pending' | 'completed' | 'overdue';
    due_date: string | null;
    contact_id: number | null;
    deal_id: number | null;
    notes: string | null;
    created_at: string;
}
export interface Quotation {
    id: number;
    quotation_number: string;
    contact_id: number | null;
    status: 'draft' | 'sent' | 'accepted' | 'rejected' | 'expired';
    subtotal: number;
    tax_amount: number;
    total: number;
    valid_until: string | null;
    notes: string | null;
    created_at: string;
}
export interface TimelineEntry {
    id: number;
    type: 'lead' | 'contact' | 'deal' | 'invoice' | 'payment' | 'quotation' | 'activity';
    title: string;
    description: string | null;
    occurred_at: string;
    entity_id: number | null;
    entity_type: string | null;
}
export interface Organization {
    id: number | string;
    name: string;
    slug: string | null;
    subdomain?: string | null;
    tenantDatabase?: string | null;
    schemaName?: string | null;
    plan?: string | null;
    status?: string | null;
    fiscalYear: number | null;
    ownerName?: string | null;
    ownerEmail?: string | null;
    domain?: string | null;
    domainUrl?: string | null;
    createdAt?: string;
}
export interface User {
    id: number | string;
    name: string | null;
    email: string;
    role: string | null;
    organizationId?: number | string | null;
    createdAt?: string;
}
export interface AuthCompany {
    id: string;
    organizationId?: string;
    name: string;
    code?: string | null;
    currency?: string | null;
}
export interface AuthFiscalYear {
    id: string;
    name: string | null;
    startDate: string | null;
    endDate: string | null;
    status?: string | null;
}
export interface AuthUserFiscalYear {
    id: string;
    fiscalYearId: string;
    currentDate?: string | null;
    fiscalYear: AuthFiscalYear | null;
}
export type DocumentType = 'general' | 'invoice' | 'quotation' | 'purchase_order' | 'contract' | 'receipt' | 'voucher' | 'report' | 'other';
export type DocumentStatus = 'draft' | 'in_review' | 'approved' | 'published' | 'archived';
export type DocumentAccessLevel = 'view' | 'edit' | 'manage';
export interface DocumentShare {
    id: string;
    documentId: string;
    userId: string;
    userName: string | null;
    userEmail: string | null;
    accessLevel: DocumentAccessLevel;
    createdBy: string | null;
    createdAt: string | null;
}
export interface Document {
    id: string;
    title: string;
    content: string | null;
    documentType: DocumentType;
    documentStatus: DocumentStatus;
    ownerId: string;
    ownerName: string | null;
    companyId: string | null;
    branchId: string | null;
    fiscalYearId: string | null;
    voucherId: string | null;
    link: string | null;
    fileName: string | null;
    fileSize: number | null;
    mimeType: string | null;
    hasFile: boolean;
    downloadUrl: string | null;
    createdBy: string | null;
    updatedBy: string | null;
    createdAt: string | null;
    updatedAt: string | null;
    shares: DocumentShare[] | null;
}
export interface DocumentMeta {
    types: {
        value: DocumentType;
        label: string;
    }[];
    statuses: {
        value: DocumentStatus;
        label: string;
    }[];
    transitions: Record<string, DocumentStatus[]>;
}
export interface DocumentListMeta {
    currentPage: number;
    lastPage: number;
    perPage: number;
    total: number;
}
export interface ShareableUser {
    id: string;
    name: string;
    email: string;
    role: string;
}
export interface TenantDomain {
    id: string;
    organizationId: string;
    domain: string;
    isPrimary: boolean;
    status: string;
    verifiedAt: string | null;
    createdAt: string | null;
    updatedAt: string | null;
}
export interface ConversionResult {
    contact_id: number | null;
    deal_id: number | null;
}
//# sourceMappingURL=erp-types.d.ts.map