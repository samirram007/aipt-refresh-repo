import type { AuthCompany, AuthUserFiscalYear, Contact, Deal, Document, DocumentListMeta, DocumentMeta, Lead, Organization, Quotation, ShareableUser, TenantDomain, User } from './erp-types';
/**
 * API base URL per environment:
 * - local/development/test: VITE_API_BASE_URL from env files
 * - production: relative /api by default (same-origin), override with VITE_API_BASE_URL
 */
export declare const API_BASE_URL: string;
export declare const SELECTED_COMPANY_STORAGE_KEY = "company_id";
export declare function getSelectedCompanyId(): string | null;
export declare function setSelectedCompanyId(companyId: string | null): void;
export declare const api: import("axios").AxiosInstance;
export declare const API: {
    baseURL: string;
    auth: {
        login: (data: {
            email: string;
            password: string;
        }) => Promise<{
            token?: string;
            accessToken?: string;
            user?: User;
            organization?: Organization;
            company?: AuthCompany | null;
            userFiscalYear?: AuthUserFiscalYear | null;
        }>;
        register: (data: {
            name: string;
            email: string;
            password: string;
            passwordConfirmation: string;
            organizationName: string;
            organizationSlug: string;
            fiscalYear: number;
            domain?: string | null;
            plan?: string | null;
        }) => Promise<{
            token?: string;
            accessToken?: string;
            user?: User;
            organization?: Organization;
            domain?: string;
            domainUrl?: string;
            database?: string;
        }>;
        logout: () => Promise<any>;
        me: () => Promise<{
            user: User;
            organization?: Organization;
            company?: AuthCompany | null;
            userFiscalYear?: AuthUserFiscalYear | null;
        }>;
        refresh: () => Promise<any>;
    };
    userFiscalYears: {
        create: (data: {
            fiscal_year_id: string;
            start_date?: string;
            end_date?: string;
        }) => Promise<{
            data: AuthUserFiscalYear;
        }>;
    };
    platform: {
        company: () => Promise<{
            data: any;
        }>;
        domains: {
            list: () => Promise<{
                data: TenantDomain[];
            }>;
            create: (data: {
                domain: string;
            }) => Promise<{
                data: TenantDomain;
            }>;
            remove: (id: string) => Promise<any>;
            check: (domain: string) => Promise<{
                data: {
                    domain: string;
                    available: boolean;
                };
            }>;
        };
        companies: {
            list: (params?: Record<string, any>) => Promise<{
                data: any[];
            }>;
            create: (data: {
                name: string;
                code: string;
                currency?: string;
                isActive?: boolean;
            }) => Promise<any>;
        };
    };
    documents: {
        meta: () => Promise<{
            data: DocumentMeta;
        }>;
        list: (params?: Record<string, any>) => Promise<{
            data: Document[];
            meta: DocumentListMeta;
        }>;
        get: (id: string) => Promise<{
            data: Document;
        }>;
        create: (data: Record<string, any>, file?: File | null) => Promise<{
            data: Document;
        }>;
        update: (id: string, data: Record<string, any>, file?: File | null) => Promise<{
            data: Document;
        }>;
        uploadFile: (id: string, file: File) => Promise<{
            data: Document;
        }>;
        changeStatus: (id: string, documentStatus: string) => Promise<{
            data: Document;
        }>;
        remove: (id: string) => Promise<any>;
        download: (id: string) => Promise<Blob>;
        shareableUsers: (search?: string) => Promise<{
            data: ShareableUser[];
        }>;
        shares: {
            list: (documentId: string) => Promise<{
                data: Document['shares'];
            }>;
            add: (documentId: string, data: {
                userId: string;
                accessLevel?: string;
            }) => Promise<{
                data: any;
            }>;
            update: (documentId: string, userId: string, data: {
                accessLevel: string;
            }) => Promise<{
                data: any;
            }>;
            remove: (documentId: string, userId: string) => Promise<any>;
        };
    };
    crm: {
        contacts: {
            list: (params?: Record<string, any>) => Promise<{
                data: Contact[];
            }>;
            create: (data: any) => Promise<any>;
            update: (id: string, data: any) => Promise<any>;
            remove: (id: string | number) => Promise<any>;
        };
        leads: {
            list: (params?: Record<string, any>) => Promise<{
                data: Lead[];
            }>;
            create: (data: any) => Promise<any>;
            update: (id: string, data: any) => Promise<any>;
            remove: (id: string) => Promise<any>;
            qualify: (id: string, data?: any) => Promise<any>;
            convert: (id: string, data: {
                company_id: string;
                customer_code?: string;
                idempotency_key?: string;
            }) => Promise<any>;
        };
        opportunities: {
            list: (params?: Record<string, any>) => Promise<{
                data: any[];
            }>;
            create: (data: any) => Promise<any>;
            update: (id: string, data: any) => Promise<any>;
            remove: (id: string) => Promise<any>;
            submitOrder: (id: string, data: any, idempotencyKey?: string) => Promise<any>;
        };
        deals: {
            list: (params?: Record<string, any>) => Promise<{
                data: Deal[];
            }>;
            create: (data: any) => Promise<any>;
            update: (id: string, data: any) => Promise<any>;
            remove: (id: string) => Promise<any>;
        };
        quotations: {
            list: (params?: Record<string, any>) => Promise<{
                data: Quotation[];
            }>;
            create: (data: any) => Promise<any>;
            update: (id: string, data: any) => Promise<any>;
            approve: (id: string) => Promise<any>;
            accept: (id: string) => Promise<any>;
            revise: (id: string, data: any) => Promise<any>;
            remove: (id: string) => Promise<any>;
        };
        activities: {
            list: (params?: Record<string, any>) => Promise<{
                data: any[];
            }>;
            create: (data: any) => Promise<any>;
            update: (id: string, data: any) => Promise<any>;
            complete: (id: string) => Promise<any>;
            remove: (id: string) => Promise<any>;
        };
        timeline: {
            forCustomer: (customerId: string) => Promise<{
                data: any[];
                erp: any;
            }>;
            forContact: (contactId: string) => Promise<{
                data: any[];
            }>;
            forDeal: (dealId: string) => Promise<{
                data: any[];
            }>;
        };
        submitOrder: (dealId: string, data?: any) => Promise<any>;
    };
    integrations: {
        customers: {
            list: (params?: Record<string, any>) => Promise<{
                data: any[];
            }>;
            create: (data: any) => Promise<any>;
        };
        products: {
            list: (params?: Record<string, any>) => Promise<{
                data: any[];
            }>;
            create: (data: any) => Promise<any>;
        };
        priceLists: {
            list: (params?: Record<string, any>) => Promise<{
                data: any[];
            }>;
        };
        inventory: {
            availability: (params?: Record<string, any>) => Promise<{
                data: any[];
            }>;
            set: (data: any) => Promise<any>;
        };
        fiscalYears: {
            create: (data: any) => Promise<any>;
        };
        salesOrders: {
            list: (params?: Record<string, any>) => Promise<{
                data: any[];
            }>;
            create: (data: any, idempotencyKey?: string) => Promise<any>;
            get: (id: string) => Promise<{
                data: any;
            }>;
        };
        invoices: {
            list: (params?: Record<string, any>) => Promise<{
                data: any[];
            }>;
            create: (data: any) => Promise<any>;
            post: (id: string, data?: any) => Promise<any>;
            cancel: (id: string, data?: any) => Promise<any>;
            get: (id: string) => Promise<{
                data: any;
            }>;
        };
        payments: {
            list: (params?: Record<string, any>) => Promise<{
                data: any[];
            }>;
            create: (data: any) => Promise<any>;
            allocate: (id: string, invoiceId: string) => Promise<any>;
            reverse: (id: string) => Promise<any>;
            get: (id: string) => Promise<{
                data: any;
            }>;
        };
        deliveries: {
            create: (data: any) => Promise<any>;
            updateStatus: (id: string, data: {
                status: 'dispatched' | 'delivered' | 'failed';
                reason?: string;
            }) => Promise<any>;
        };
    };
};
//# sourceMappingURL=api.d.ts.map