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
}
export interface Tenant {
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
    tenantId?: number | string | null;
    avatar?: string | null;
    avatarUrl?: string | null;
    createdAt?: string;
}
export interface AuthCompany {
    id: string;
    tenantId?: string;
    name: string;
    code?: string | null;
    currency?: string | null;
    databaseName?: string | null;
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
    counts?: {
        total: number;
        byStatus: Record<string, number>;
        byType: Record<string, number>;
    };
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
    tenantId: string;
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