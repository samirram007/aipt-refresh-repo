import type { AxiosInstance } from 'axios';
import { type LeadCreateInput, type ContactCreateInput, type OpportunityCreateInput, type ActivityCreateInput } from './models';
type ListParams = Record<string, string | number | boolean | undefined>;
/**
 * Typed client for the tenant CRM API (`/api/v1/crm`).
 * Pass the app axios instance so auth headers and base URL are shared.
 */
export declare function createCrmClient(http: AxiosInstance): {
    leads: {
        list: (params?: ListParams) => Promise<{
            [x: string]: unknown;
            id: string;
            first_name: string;
            last_name?: string | null | undefined;
            email?: string | null | undefined;
            phone?: string | null | undefined;
            company?: string | null | undefined;
            status: string;
            source?: string | null | undefined;
            score?: number | null | undefined;
            value?: string | number | null | undefined;
            notes?: string | null | undefined;
            created_at?: string | null | undefined;
        }[]>;
        get: (id: string) => Promise<{
            [x: string]: unknown;
            id: string;
            first_name: string;
            last_name?: string | null | undefined;
            email?: string | null | undefined;
            phone?: string | null | undefined;
            company?: string | null | undefined;
            status: string;
            source?: string | null | undefined;
            score?: number | null | undefined;
            value?: string | number | null | undefined;
            notes?: string | null | undefined;
            created_at?: string | null | undefined;
        }>;
        create: (input: LeadCreateInput) => Promise<{
            [x: string]: unknown;
            id: string;
            first_name: string;
            last_name?: string | null | undefined;
            email?: string | null | undefined;
            phone?: string | null | undefined;
            company?: string | null | undefined;
            status: string;
            source?: string | null | undefined;
            score?: number | null | undefined;
            value?: string | number | null | undefined;
            notes?: string | null | undefined;
            created_at?: string | null | undefined;
        }>;
        update: (id: string, input: Partial<LeadCreateInput>) => Promise<{
            [x: string]: unknown;
            id: string;
            first_name: string;
            last_name?: string | null | undefined;
            email?: string | null | undefined;
            phone?: string | null | undefined;
            company?: string | null | undefined;
            status: string;
            source?: string | null | undefined;
            score?: number | null | undefined;
            value?: string | number | null | undefined;
            notes?: string | null | undefined;
            created_at?: string | null | undefined;
        }>;
        qualify: (id: string, score?: number, notes?: string) => Promise<{
            [x: string]: unknown;
            id: string;
            first_name: string;
            last_name?: string | null | undefined;
            email?: string | null | undefined;
            phone?: string | null | undefined;
            company?: string | null | undefined;
            status: string;
            source?: string | null | undefined;
            score?: number | null | undefined;
            value?: string | number | null | undefined;
            notes?: string | null | undefined;
            created_at?: string | null | undefined;
        }>;
        convert: (id: string, companyId?: string) => Promise<{
            [x: string]: unknown;
            id: string;
            first_name: string;
            last_name?: string | null | undefined;
            email?: string | null | undefined;
            phone?: string | null | undefined;
            company?: string | null | undefined;
            status: string;
            source?: string | null | undefined;
            score?: number | null | undefined;
            value?: string | number | null | undefined;
            notes?: string | null | undefined;
            created_at?: string | null | undefined;
        }>;
        remove: (id: string) => Promise<void>;
    };
    contacts: {
        list: (params?: ListParams) => Promise<{
            [x: string]: unknown;
            id: string;
            first_name: string;
            last_name?: string | null | undefined;
            email?: string | null | undefined;
            phone?: string | null | undefined;
            company?: string | null | undefined;
            designation?: string | null | undefined;
            type?: string | null | undefined;
            notes?: string | null | undefined;
            created_at?: string | null | undefined;
        }[]>;
        get: (id: string) => Promise<{
            [x: string]: unknown;
            id: string;
            first_name: string;
            last_name?: string | null | undefined;
            email?: string | null | undefined;
            phone?: string | null | undefined;
            company?: string | null | undefined;
            designation?: string | null | undefined;
            type?: string | null | undefined;
            notes?: string | null | undefined;
            created_at?: string | null | undefined;
        }>;
        create: (input: ContactCreateInput) => Promise<{
            [x: string]: unknown;
            id: string;
            first_name: string;
            last_name?: string | null | undefined;
            email?: string | null | undefined;
            phone?: string | null | undefined;
            company?: string | null | undefined;
            designation?: string | null | undefined;
            type?: string | null | undefined;
            notes?: string | null | undefined;
            created_at?: string | null | undefined;
        }>;
        remove: (id: string) => Promise<void>;
    };
    opportunities: {
        list: (params?: ListParams) => Promise<{
            [x: string]: unknown;
            id: string;
            name?: string | null | undefined;
            title?: string | null | undefined;
            stage?: string | null | undefined;
            status?: string | null | undefined;
            amount?: string | number | null | undefined;
            expected_close_date?: string | null | undefined;
            customer_id?: string | null | undefined;
            created_at?: string | null | undefined;
        }[]>;
        get: (id: string) => Promise<{
            [x: string]: unknown;
            id: string;
            name?: string | null | undefined;
            title?: string | null | undefined;
            stage?: string | null | undefined;
            status?: string | null | undefined;
            amount?: string | number | null | undefined;
            expected_close_date?: string | null | undefined;
            customer_id?: string | null | undefined;
            created_at?: string | null | undefined;
        }>;
        create: (input: OpportunityCreateInput) => Promise<{
            [x: string]: unknown;
            id: string;
            name?: string | null | undefined;
            title?: string | null | undefined;
            stage?: string | null | undefined;
            status?: string | null | undefined;
            amount?: string | number | null | undefined;
            expected_close_date?: string | null | undefined;
            customer_id?: string | null | undefined;
            created_at?: string | null | undefined;
        }>;
        submitOrder: (id: string, body: Record<string, unknown>) => Promise<{
            [x: string]: unknown;
            id: string;
            name?: string | null | undefined;
            title?: string | null | undefined;
            stage?: string | null | undefined;
            status?: string | null | undefined;
            amount?: string | number | null | undefined;
            expected_close_date?: string | null | undefined;
            customer_id?: string | null | undefined;
            created_at?: string | null | undefined;
        }>;
        remove: (id: string) => Promise<void>;
    };
    quotations: {
        list: (params?: ListParams) => Promise<{
            [x: string]: unknown;
            id: string;
            quotation_no?: string | null | undefined;
            status?: string | null | undefined;
            total_amount?: string | number | null | undefined;
            customer_id?: string | null | undefined;
            created_at?: string | null | undefined;
        }[]>;
        get: (id: string) => Promise<{
            [x: string]: unknown;
            id: string;
            quotation_no?: string | null | undefined;
            status?: string | null | undefined;
            total_amount?: string | number | null | undefined;
            customer_id?: string | null | undefined;
            created_at?: string | null | undefined;
        }>;
        approve: (id: string) => Promise<{
            [x: string]: unknown;
            id: string;
            quotation_no?: string | null | undefined;
            status?: string | null | undefined;
            total_amount?: string | number | null | undefined;
            customer_id?: string | null | undefined;
            created_at?: string | null | undefined;
        }>;
        accept: (id: string) => Promise<{
            [x: string]: unknown;
            id: string;
            quotation_no?: string | null | undefined;
            status?: string | null | undefined;
            total_amount?: string | number | null | undefined;
            customer_id?: string | null | undefined;
            created_at?: string | null | undefined;
        }>;
    };
    activities: {
        list: (params?: ListParams) => Promise<{
            [x: string]: unknown;
            id: string;
            subject?: string | null | undefined;
            type?: string | null | undefined;
            status?: string | null | undefined;
            due_at?: string | null | undefined;
            created_at?: string | null | undefined;
        }[]>;
        create: (input: ActivityCreateInput) => Promise<{
            [x: string]: unknown;
            id: string;
            subject?: string | null | undefined;
            type?: string | null | undefined;
            status?: string | null | undefined;
            due_at?: string | null | undefined;
            created_at?: string | null | undefined;
        }>;
        complete: (id: string, body?: Record<string, unknown>) => Promise<{
            [x: string]: unknown;
            id: string;
            subject?: string | null | undefined;
            type?: string | null | undefined;
            status?: string | null | undefined;
            due_at?: string | null | undefined;
            created_at?: string | null | undefined;
        }>;
    };
};
export type CrmClient = ReturnType<typeof createCrmClient>;
export {};
//# sourceMappingURL=client.d.ts.map