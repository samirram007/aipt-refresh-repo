export { default as axios } from 'axios';
export { AxiosError } from 'axios';
import type { AuthCompany, AuthUserFiscalYear, Document, DocumentListMeta, DocumentMeta, Tenant, ShareableUser, TenantDomain, User } from './erp-types';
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
export declare function resolveAssetUrl(path?: string | null): string | null;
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
            tenant?: Tenant;
            company?: AuthCompany | null;
            userFiscalYear?: AuthUserFiscalYear | null;
        }>;
        register: (data: {
            name: string;
            email: string;
            password: string;
            passwordConfirmation: string;
            tenantName?: string;
            tenantSlug?: string;
            fiscalYear?: number;
            domain?: string | null;
            plan?: string | null;
        }) => Promise<{
            token?: string;
            accessToken?: string;
            user?: User;
            tenant?: Tenant;
            domain?: string;
            domainUrl?: string;
            database?: string;
        }>;
        logout: () => Promise<any>;
        me: () => Promise<{
            user: User;
            tenant?: Tenant;
            company?: AuthCompany | null;
            userFiscalYear?: AuthUserFiscalYear | null;
        }>;
        updateProfile: (data: {
            name: string;
            email: string;
        }) => Promise<{
            message?: string;
            user?: User;
        }>;
        uploadAvatar: (file: File) => Promise<{
            message?: string;
            user?: User;
        }>;
        removeAvatar: () => Promise<{
            message?: string;
            user?: User;
        }>;
        changePassword: (data: {
            current_password: string;
            new_password: string;
            new_password_confirmation: string;
        }) => Promise<any>;
        refresh: () => Promise<string>;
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
    currencies: {
        list: () => Promise<{
            data: any[];
        }>;
    };
    platform: {
        auth: {
            login: (data: {
                email: string;
                password: string;
            }) => Promise<{
                token?: string;
                accessToken?: string;
                user?: any;
            }>;
        };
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
    tenant: {
        auth: {
            login: (data: {
                email: string;
                password: string;
            }) => Promise<{
                token?: string;
                accessToken?: string;
                user?: any;
                tenant?: any;
            }>;
            register: (data: {
                name: string;
                email: string;
                password: string;
                passwordConfirmation: string;
            }) => Promise<{
                token?: string;
                accessToken?: string;
                user?: any;
                tenant?: any;
            }>;
            logout: () => Promise<any>;
            me: () => Promise<{
                tenant?: Tenant;
            }>;
        };
        companies: {
            list: () => Promise<{
                data: any[];
            }>;
            create: (data: {
                name: string;
                code: string;
                domain?: string;
                currency?: string;
                isActive?: boolean;
            }) => Promise<{
                data: any;
            }>;
            update: (companyId: string, data: {
                name?: string;
                code?: string;
                domain?: string | null;
                subdomain?: string | null;
                currency?: string;
                isActive?: boolean;
            }) => Promise<{
                data: any;
            }>;
            remove: (companyId: string) => Promise<{
                data?: any;
            }>;
            restore: (companyId: string) => Promise<{
                data: any;
            }>;
            database: {
                start: (companyId: string, data: {
                    databaseName?: string;
                    fiscalYear?: number;
                    fiscalYearName?: string;
                    createFiscalYear?: boolean;
                    startDate?: string;
                    endDate?: string;
                    timezone?: string;
                }) => Promise<{
                    data: any;
                }>;
                update: (companyId: string, data: {
                    databaseName?: string;
                    timezone?: string;
                }) => Promise<{
                    data: any;
                }>;
                remove: (companyId: string) => Promise<{
                    data: any;
                }>;
                backups: (companyId: string) => Promise<{
                    data: any[];
                }>;
                createBackup: (companyId: string) => Promise<{
                    data: any;
                }>;
                restoreBackup: (companyId: string, backupId: string) => Promise<{
                    data: any;
                }>;
                downloadBackup: (companyId: string, backupId: string) => Promise<Blob>;
            };
            domains: {
                list: (companyId: string) => Promise<{
                    data: any[];
                }>;
                create: (companyId: string, data: {
                    domain: string;
                }) => Promise<{
                    data: any;
                }>;
                remove: (companyId: string, domainId: string) => Promise<any>;
            };
            fiscalYears: {
                create: (companyId: string, data: {
                    name?: string;
                    year?: number;
                    start_date?: string;
                    end_date?: string;
                    status?: 'open' | 'closed';
                    isActive?: boolean;
                }) => Promise<{
                    data: any;
                }>;
            };
            modules: {
                list: (companyId: string) => Promise<{
                    data: any[];
                }>;
                update: (companyId: string, module: string, enabled: boolean) => Promise<{
                    data: any;
                }>;
            };
        };
        modules: {
            list: () => Promise<{
                data: any[];
            }>;
            update: (module: string, enabled: boolean) => Promise<{
                data: any;
            }>;
        };
        domain: {
            update: (data: {
                domain: string;
            }) => Promise<{
                data: any;
            }>;
        };
    };
    companyDatabase: {
        backups: () => Promise<{
            data: any[];
        }>;
        createBackup: () => Promise<{
            data: any;
        }>;
        restoreBackup: (backupId: string) => Promise<{
            data: any;
        }>;
        downloadBackup: (backupId: string) => Promise<Blob>;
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