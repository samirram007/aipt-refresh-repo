import { z } from 'zod';
export declare const PlatformUserRoleSchema: z.ZodEnum<{
    admin: "admin";
    developer: "developer";
    maintainer: "maintainer";
}>;
export type PlatformUserRole = z.infer<typeof PlatformUserRoleSchema>;
export declare const PlatformUserSchema: z.ZodObject<{
    id: z.ZodString;
    name: z.ZodString;
    email: z.ZodString;
    role: z.ZodEnum<{
        admin: "admin";
        developer: "developer";
        maintainer: "maintainer";
    }>;
    isActive: z.ZodBoolean;
    emailVerifiedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    createdAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    updatedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
}, z.core.$strip>;
export type PlatformUser = z.infer<typeof PlatformUserSchema>;
export declare const PlatformUserLoginSchema: z.ZodObject<{
    email: z.ZodString;
    password: z.ZodString;
}, z.core.$strip>;
export type PlatformUserLoginInput = z.infer<typeof PlatformUserLoginSchema>;
export declare const PlatformUserLoginResponseSchema: z.ZodObject<{
    status: z.ZodOptional<z.ZodBoolean>;
    code: z.ZodOptional<z.ZodNumber>;
    message: z.ZodOptional<z.ZodString>;
    token: z.ZodString;
    admin: z.ZodObject<{
        id: z.ZodString;
        name: z.ZodString;
        email: z.ZodString;
        role: z.ZodEnum<{
            admin: "admin";
            developer: "developer";
            maintainer: "maintainer";
        }>;
        isActive: z.ZodBoolean;
        emailVerifiedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        createdAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        updatedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    }, z.core.$strip>;
}, z.core.$strip>;
export type PlatformUserLoginResponse = z.infer<typeof PlatformUserLoginResponseSchema>;
export declare const PlatformUserMeResponseSchema: z.ZodObject<{
    status: z.ZodOptional<z.ZodBoolean>;
    code: z.ZodOptional<z.ZodNumber>;
    message: z.ZodOptional<z.ZodString>;
    admin: z.ZodObject<{
        id: z.ZodString;
        name: z.ZodString;
        email: z.ZodString;
        role: z.ZodEnum<{
            admin: "admin";
            developer: "developer";
            maintainer: "maintainer";
        }>;
        isActive: z.ZodBoolean;
        emailVerifiedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        createdAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        updatedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    }, z.core.$strip>;
}, z.core.$strip>;
export declare const PlatformDomainSchema: z.ZodObject<{
    id: z.ZodString;
    organizationId: z.ZodString;
    domain: z.ZodString;
    isPrimary: z.ZodBoolean;
    status: z.ZodString;
    verifiedAt: z.ZodNullable<z.ZodString>;
    createdAt: z.ZodNullable<z.ZodString>;
    updatedAt: z.ZodNullable<z.ZodString>;
}, z.core.$strip>;
export type PlatformDomain = z.infer<typeof PlatformDomainSchema>;
export declare const PlatformFiscalYearSchema: z.ZodObject<{
    id: z.ZodString;
    name: z.ZodString;
    schemaName: z.ZodString;
    startDate: z.ZodNullable<z.ZodString>;
    endDate: z.ZodNullable<z.ZodString>;
    status: z.ZodString;
    isActive: z.ZodBoolean;
}, z.core.$strip>;
export type PlatformFiscalYear = z.infer<typeof PlatformFiscalYearSchema>;
export declare const PlatformCompanySchema: z.ZodObject<{
    id: z.ZodString;
    organizationId: z.ZodString;
    name: z.ZodString;
    code: z.ZodString;
    currency: z.ZodString;
    isActive: z.ZodBoolean;
    fiscalYears: z.ZodOptional<z.ZodArray<z.ZodObject<{
        id: z.ZodString;
        name: z.ZodString;
        schemaName: z.ZodString;
        startDate: z.ZodNullable<z.ZodString>;
        endDate: z.ZodNullable<z.ZodString>;
        status: z.ZodString;
        isActive: z.ZodBoolean;
    }, z.core.$strip>>>;
    createdAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    updatedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
}, z.core.$strip>;
export type PlatformCompany = z.infer<typeof PlatformCompanySchema>;
export declare const PlatformModuleSchema: z.ZodObject<{
    key: z.ZodString;
    label: z.ZodString;
    enabled: z.ZodBoolean;
    default: z.ZodBoolean;
}, z.core.$strip>;
export type PlatformModule = z.infer<typeof PlatformModuleSchema>;
export declare const PlatformTenantUserSchema: z.ZodObject<{
    id: z.ZodString;
    name: z.ZodString;
    email: z.ZodString;
    role: z.ZodString;
    createdAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
}, z.core.$strip>;
export type PlatformTenantUser = z.infer<typeof PlatformTenantUserSchema>;
export declare const PlatformTenantSettingsSchema: z.ZodOptional<z.ZodNullable<z.ZodObject<{
    timezone: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    invoiceFooter: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    locale: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    currency: z.ZodOptional<z.ZodNullable<z.ZodString>>;
}, z.core.$loose>>>;
export type PlatformTenantSettings = z.infer<typeof PlatformTenantSettingsSchema>;
export declare const PlatformOrganizationSummarySchema: z.ZodObject<{
    id: z.ZodString;
    name: z.ZodString;
    slug: z.ZodString;
    subdomain: z.ZodNullable<z.ZodString>;
    tenantDatabase: z.ZodNullable<z.ZodString>;
    schemaName: z.ZodNullable<z.ZodString>;
    plan: z.ZodNullable<z.ZodString>;
    status: z.ZodNullable<z.ZodString>;
    fiscalYear: z.ZodNullable<z.ZodNumber>;
    settings: z.ZodOptional<z.ZodNullable<z.ZodObject<{
        timezone: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        invoiceFooter: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        locale: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        currency: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    }, z.core.$loose>>>;
    ownerName: z.ZodNullable<z.ZodString>;
    ownerEmail: z.ZodNullable<z.ZodString>;
    primaryDomain: z.ZodNullable<z.ZodString>;
    domainsCount: z.ZodNumber;
    companiesCount: z.ZodNumber;
    enabledModulesCount: z.ZodNumber;
    createdAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    updatedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
}, z.core.$strip>;
export type PlatformOrganizationSummary = z.infer<typeof PlatformOrganizationSummarySchema>;
export declare const PlatformOrganizationDetailSchema: z.ZodObject<{
    id: z.ZodString;
    name: z.ZodString;
    slug: z.ZodString;
    subdomain: z.ZodNullable<z.ZodString>;
    tenantDatabase: z.ZodNullable<z.ZodString>;
    schemaName: z.ZodNullable<z.ZodString>;
    plan: z.ZodNullable<z.ZodString>;
    status: z.ZodNullable<z.ZodString>;
    fiscalYear: z.ZodNullable<z.ZodNumber>;
    settings: z.ZodOptional<z.ZodNullable<z.ZodObject<{
        timezone: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        invoiceFooter: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        locale: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        currency: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    }, z.core.$loose>>>;
    ownerName: z.ZodNullable<z.ZodString>;
    ownerEmail: z.ZodNullable<z.ZodString>;
    primaryDomain: z.ZodNullable<z.ZodString>;
    domainsCount: z.ZodNumber;
    companiesCount: z.ZodNumber;
    enabledModulesCount: z.ZodNumber;
    createdAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    updatedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    domains: z.ZodArray<z.ZodObject<{
        id: z.ZodString;
        organizationId: z.ZodString;
        domain: z.ZodString;
        isPrimary: z.ZodBoolean;
        status: z.ZodString;
        verifiedAt: z.ZodNullable<z.ZodString>;
        createdAt: z.ZodNullable<z.ZodString>;
        updatedAt: z.ZodNullable<z.ZodString>;
    }, z.core.$strip>>;
    companies: z.ZodArray<z.ZodObject<{
        id: z.ZodString;
        organizationId: z.ZodString;
        name: z.ZodString;
        code: z.ZodString;
        currency: z.ZodString;
        isActive: z.ZodBoolean;
        fiscalYears: z.ZodOptional<z.ZodArray<z.ZodObject<{
            id: z.ZodString;
            name: z.ZodString;
            schemaName: z.ZodString;
            startDate: z.ZodNullable<z.ZodString>;
            endDate: z.ZodNullable<z.ZodString>;
            status: z.ZodString;
            isActive: z.ZodBoolean;
        }, z.core.$strip>>>;
        createdAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        updatedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    }, z.core.$strip>>;
    modules: z.ZodArray<z.ZodObject<{
        key: z.ZodString;
        label: z.ZodString;
        enabled: z.ZodBoolean;
        default: z.ZodBoolean;
    }, z.core.$strip>>;
    tenantUsers: z.ZodArray<z.ZodObject<{
        id: z.ZodString;
        name: z.ZodString;
        email: z.ZodString;
        role: z.ZodString;
        createdAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    }, z.core.$strip>>;
}, z.core.$strip>;
export type PlatformOrganizationDetail = z.infer<typeof PlatformOrganizationDetailSchema>;
export declare const PlatformOrganizationListMetaSchema: z.ZodObject<{
    currentPage: z.ZodNumber;
    lastPage: z.ZodNumber;
    perPage: z.ZodNumber;
    total: z.ZodNumber;
}, z.core.$strip>;
export type PlatformOrganizationListMeta = z.infer<typeof PlatformOrganizationListMetaSchema>;
export declare const PlatformOrganizationListResponseSchema: z.ZodObject<{
    status: z.ZodOptional<z.ZodBoolean>;
    code: z.ZodOptional<z.ZodNumber>;
    message: z.ZodOptional<z.ZodString>;
    data: z.ZodArray<z.ZodObject<{
        id: z.ZodString;
        name: z.ZodString;
        slug: z.ZodString;
        subdomain: z.ZodNullable<z.ZodString>;
        tenantDatabase: z.ZodNullable<z.ZodString>;
        schemaName: z.ZodNullable<z.ZodString>;
        plan: z.ZodNullable<z.ZodString>;
        status: z.ZodNullable<z.ZodString>;
        fiscalYear: z.ZodNullable<z.ZodNumber>;
        settings: z.ZodOptional<z.ZodNullable<z.ZodObject<{
            timezone: z.ZodOptional<z.ZodNullable<z.ZodString>>;
            invoiceFooter: z.ZodOptional<z.ZodNullable<z.ZodString>>;
            locale: z.ZodOptional<z.ZodNullable<z.ZodString>>;
            currency: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        }, z.core.$loose>>>;
        ownerName: z.ZodNullable<z.ZodString>;
        ownerEmail: z.ZodNullable<z.ZodString>;
        primaryDomain: z.ZodNullable<z.ZodString>;
        domainsCount: z.ZodNumber;
        companiesCount: z.ZodNumber;
        enabledModulesCount: z.ZodNumber;
        createdAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        updatedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    }, z.core.$strip>>;
    meta: z.ZodObject<{
        currentPage: z.ZodNumber;
        lastPage: z.ZodNumber;
        perPage: z.ZodNumber;
        total: z.ZodNumber;
    }, z.core.$strip>;
}, z.core.$strip>;
export type PlatformOrganizationListResponse = z.infer<typeof PlatformOrganizationListResponseSchema>;
export declare const PlatformOrganizationDetailResponseSchema: z.ZodObject<{
    status: z.ZodOptional<z.ZodBoolean>;
    code: z.ZodOptional<z.ZodNumber>;
    message: z.ZodOptional<z.ZodString>;
    data: z.ZodObject<{
        id: z.ZodString;
        name: z.ZodString;
        slug: z.ZodString;
        subdomain: z.ZodNullable<z.ZodString>;
        tenantDatabase: z.ZodNullable<z.ZodString>;
        schemaName: z.ZodNullable<z.ZodString>;
        plan: z.ZodNullable<z.ZodString>;
        status: z.ZodNullable<z.ZodString>;
        fiscalYear: z.ZodNullable<z.ZodNumber>;
        settings: z.ZodOptional<z.ZodNullable<z.ZodObject<{
            timezone: z.ZodOptional<z.ZodNullable<z.ZodString>>;
            invoiceFooter: z.ZodOptional<z.ZodNullable<z.ZodString>>;
            locale: z.ZodOptional<z.ZodNullable<z.ZodString>>;
            currency: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        }, z.core.$loose>>>;
        ownerName: z.ZodNullable<z.ZodString>;
        ownerEmail: z.ZodNullable<z.ZodString>;
        primaryDomain: z.ZodNullable<z.ZodString>;
        domainsCount: z.ZodNumber;
        companiesCount: z.ZodNumber;
        enabledModulesCount: z.ZodNumber;
        createdAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        updatedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        domains: z.ZodArray<z.ZodObject<{
            id: z.ZodString;
            organizationId: z.ZodString;
            domain: z.ZodString;
            isPrimary: z.ZodBoolean;
            status: z.ZodString;
            verifiedAt: z.ZodNullable<z.ZodString>;
            createdAt: z.ZodNullable<z.ZodString>;
            updatedAt: z.ZodNullable<z.ZodString>;
        }, z.core.$strip>>;
        companies: z.ZodArray<z.ZodObject<{
            id: z.ZodString;
            organizationId: z.ZodString;
            name: z.ZodString;
            code: z.ZodString;
            currency: z.ZodString;
            isActive: z.ZodBoolean;
            fiscalYears: z.ZodOptional<z.ZodArray<z.ZodObject<{
                id: z.ZodString;
                name: z.ZodString;
                schemaName: z.ZodString;
                startDate: z.ZodNullable<z.ZodString>;
                endDate: z.ZodNullable<z.ZodString>;
                status: z.ZodString;
                isActive: z.ZodBoolean;
            }, z.core.$strip>>>;
            createdAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
            updatedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        }, z.core.$strip>>;
        modules: z.ZodArray<z.ZodObject<{
            key: z.ZodString;
            label: z.ZodString;
            enabled: z.ZodBoolean;
            default: z.ZodBoolean;
        }, z.core.$strip>>;
        tenantUsers: z.ZodArray<z.ZodObject<{
            id: z.ZodString;
            name: z.ZodString;
            email: z.ZodString;
            role: z.ZodString;
            createdAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        }, z.core.$strip>>;
    }, z.core.$strip>;
}, z.core.$strip>;
export type PlatformOrganizationDetailResponse = z.infer<typeof PlatformOrganizationDetailResponseSchema>;
export declare const PlatformDashboardSchema: z.ZodObject<{
    stats: z.ZodObject<{
        companiesTotal: z.ZodNumber;
        companiesActive: z.ZodNumber;
        companiesSuspended: z.ZodNumber;
        companiesProvisioning: z.ZodNumber;
        domainsTotal: z.ZodNumber;
        subCompaniesTotal: z.ZodNumber;
        modulesEnabled: z.ZodNumber;
        fiscalYearsTotal: z.ZodNumber;
        fiscalYearsOpen: z.ZodNumber;
        platformAdminsTotal: z.ZodNumber;
    }, z.core.$strip>;
    recentCompanies: z.ZodArray<z.ZodObject<{
        id: z.ZodString;
        name: z.ZodString;
        slug: z.ZodString;
        subdomain: z.ZodNullable<z.ZodString>;
        tenantDatabase: z.ZodNullable<z.ZodString>;
        schemaName: z.ZodNullable<z.ZodString>;
        plan: z.ZodNullable<z.ZodString>;
        status: z.ZodNullable<z.ZodString>;
        fiscalYear: z.ZodNullable<z.ZodNumber>;
        settings: z.ZodOptional<z.ZodNullable<z.ZodObject<{
            timezone: z.ZodOptional<z.ZodNullable<z.ZodString>>;
            invoiceFooter: z.ZodOptional<z.ZodNullable<z.ZodString>>;
            locale: z.ZodOptional<z.ZodNullable<z.ZodString>>;
            currency: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        }, z.core.$loose>>>;
        ownerName: z.ZodNullable<z.ZodString>;
        ownerEmail: z.ZodNullable<z.ZodString>;
        primaryDomain: z.ZodNullable<z.ZodString>;
        domainsCount: z.ZodNumber;
        companiesCount: z.ZodNumber;
        enabledModulesCount: z.ZodNumber;
        createdAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        updatedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    }, z.core.$strip>>;
}, z.core.$strip>;
export type PlatformDashboard = z.infer<typeof PlatformDashboardSchema>;
export declare const PlatformDashboardResponseSchema: z.ZodObject<{
    status: z.ZodOptional<z.ZodBoolean>;
    code: z.ZodOptional<z.ZodNumber>;
    message: z.ZodOptional<z.ZodString>;
    data: z.ZodObject<{
        stats: z.ZodObject<{
            companiesTotal: z.ZodNumber;
            companiesActive: z.ZodNumber;
            companiesSuspended: z.ZodNumber;
            companiesProvisioning: z.ZodNumber;
            domainsTotal: z.ZodNumber;
            subCompaniesTotal: z.ZodNumber;
            modulesEnabled: z.ZodNumber;
            fiscalYearsTotal: z.ZodNumber;
            fiscalYearsOpen: z.ZodNumber;
            platformAdminsTotal: z.ZodNumber;
        }, z.core.$strip>;
        recentCompanies: z.ZodArray<z.ZodObject<{
            id: z.ZodString;
            name: z.ZodString;
            slug: z.ZodString;
            subdomain: z.ZodNullable<z.ZodString>;
            tenantDatabase: z.ZodNullable<z.ZodString>;
            schemaName: z.ZodNullable<z.ZodString>;
            plan: z.ZodNullable<z.ZodString>;
            status: z.ZodNullable<z.ZodString>;
            fiscalYear: z.ZodNullable<z.ZodNumber>;
            settings: z.ZodOptional<z.ZodNullable<z.ZodObject<{
                timezone: z.ZodOptional<z.ZodNullable<z.ZodString>>;
                invoiceFooter: z.ZodOptional<z.ZodNullable<z.ZodString>>;
                locale: z.ZodOptional<z.ZodNullable<z.ZodString>>;
                currency: z.ZodOptional<z.ZodNullable<z.ZodString>>;
            }, z.core.$loose>>>;
            ownerName: z.ZodNullable<z.ZodString>;
            ownerEmail: z.ZodNullable<z.ZodString>;
            primaryDomain: z.ZodNullable<z.ZodString>;
            domainsCount: z.ZodNumber;
            companiesCount: z.ZodNumber;
            enabledModulesCount: z.ZodNumber;
            createdAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
            updatedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        }, z.core.$strip>>;
    }, z.core.$strip>;
}, z.core.$strip>;
export declare const PlatformOrganizationUpdateSchema: z.ZodObject<{
    name: z.ZodOptional<z.ZodString>;
    plan: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    status: z.ZodOptional<z.ZodEnum<{
        active: "active";
        suspended: "suspended";
    }>>;
    fiscalYear: z.ZodOptional<z.ZodNullable<z.ZodCoercedNumber<unknown>>>;
    settings: z.ZodOptional<z.ZodObject<{
        timezone: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        invoiceFooter: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        locale: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        currency: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    }, z.core.$strip>>;
    ownerName: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    ownerEmail: z.ZodUnion<[z.ZodOptional<z.ZodNullable<z.ZodString>>, z.ZodLiteral<"">]>;
}, z.core.$strip>;
export type PlatformOrganizationUpdateInput = z.infer<typeof PlatformOrganizationUpdateSchema>;
export declare const PlatformOrganizationCreateSchema: z.ZodObject<{
    name: z.ZodString;
    slug: z.ZodString;
    plan: z.ZodOptional<z.ZodString>;
    fiscalYear: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    ownerName: z.ZodString;
    ownerEmail: z.ZodString;
    ownerPassword: z.ZodUnion<[z.ZodOptional<z.ZodString>, z.ZodLiteral<"">]>;
    domain: z.ZodUnion<[z.ZodOptional<z.ZodString>, z.ZodLiteral<"">]>;
}, z.core.$strip>;
export type PlatformOrganizationCreateInput = z.infer<typeof PlatformOrganizationCreateSchema>;
export declare const PlatformFiscalYearCreateSchema: z.ZodObject<{
    year: z.ZodCoercedNumber<unknown>;
}, z.core.$strip>;
export type PlatformFiscalYearCreateInput = z.infer<typeof PlatformFiscalYearCreateSchema>;
export declare const PlatformFiscalYearUpdateSchema: z.ZodObject<{
    status: z.ZodOptional<z.ZodEnum<{
        closed: "closed";
        open: "open";
    }>>;
    isActive: z.ZodOptional<z.ZodBoolean>;
}, z.core.$strip>;
export type PlatformFiscalYearUpdateInput = z.infer<typeof PlatformFiscalYearUpdateSchema>;
export declare const PlatformFiscalYearItemResponseSchema: z.ZodObject<{
    status: z.ZodOptional<z.ZodBoolean>;
    code: z.ZodOptional<z.ZodNumber>;
    message: z.ZodOptional<z.ZodString>;
    data: z.ZodObject<{
        id: z.ZodString;
        name: z.ZodString;
        schemaName: z.ZodString;
        startDate: z.ZodNullable<z.ZodString>;
        endDate: z.ZodNullable<z.ZodString>;
        status: z.ZodString;
        isActive: z.ZodBoolean;
    }, z.core.$strip>;
}, z.core.$strip>;
export declare const PlatformDomainCreateSchema: z.ZodObject<{
    domain: z.ZodString;
}, z.core.$strip>;
export type PlatformDomainCreateInput = z.infer<typeof PlatformDomainCreateSchema>;
export declare const PlatformCompanyCreateSchema: z.ZodObject<{
    name: z.ZodString;
    code: z.ZodString;
    currency: z.ZodOptional<z.ZodString>;
    isActive: z.ZodOptional<z.ZodBoolean>;
}, z.core.$strip>;
export type PlatformCompanyCreateInput = z.infer<typeof PlatformCompanyCreateSchema>;
export declare const PlatformCompanyUpdateSchema: z.ZodObject<{
    name: z.ZodOptional<z.ZodString>;
    code: z.ZodOptional<z.ZodString>;
    currency: z.ZodOptional<z.ZodString>;
    isActive: z.ZodOptional<z.ZodBoolean>;
}, z.core.$strip>;
export type PlatformCompanyUpdateInput = z.infer<typeof PlatformCompanyUpdateSchema>;
export declare const PlatformUserCreateSchema: z.ZodObject<{
    name: z.ZodString;
    email: z.ZodString;
    role: z.ZodOptional<z.ZodEnum<{
        admin: "admin";
        developer: "developer";
        maintainer: "maintainer";
    }>>;
    password: z.ZodString;
    isActive: z.ZodOptional<z.ZodBoolean>;
}, z.core.$strip>;
export type PlatformUserCreateInput = z.infer<typeof PlatformUserCreateSchema>;
export declare const PlatformUserUpdateSchema: z.ZodObject<{
    name: z.ZodOptional<z.ZodString>;
    email: z.ZodOptional<z.ZodString>;
    role: z.ZodOptional<z.ZodEnum<{
        admin: "admin";
        developer: "developer";
        maintainer: "maintainer";
    }>>;
    password: z.ZodOptional<z.ZodString>;
    isActive: z.ZodOptional<z.ZodBoolean>;
}, z.core.$strip>;
export type PlatformUserUpdateInput = z.infer<typeof PlatformUserUpdateSchema>;
export declare const PlatformDomainItemResponseSchema: z.ZodObject<{
    status: z.ZodOptional<z.ZodBoolean>;
    code: z.ZodOptional<z.ZodNumber>;
    message: z.ZodOptional<z.ZodString>;
    data: z.ZodObject<{
        id: z.ZodString;
        organizationId: z.ZodString;
        domain: z.ZodString;
        isPrimary: z.ZodBoolean;
        status: z.ZodString;
        verifiedAt: z.ZodNullable<z.ZodString>;
        createdAt: z.ZodNullable<z.ZodString>;
        updatedAt: z.ZodNullable<z.ZodString>;
    }, z.core.$strip>;
}, z.core.$strip>;
export declare const PlatformCompanyItemResponseSchema: z.ZodObject<{
    status: z.ZodOptional<z.ZodBoolean>;
    code: z.ZodOptional<z.ZodNumber>;
    message: z.ZodOptional<z.ZodString>;
    data: z.ZodObject<{
        id: z.ZodString;
        organizationId: z.ZodString;
        name: z.ZodString;
        code: z.ZodString;
        currency: z.ZodString;
        isActive: z.ZodBoolean;
        fiscalYears: z.ZodOptional<z.ZodArray<z.ZodObject<{
            id: z.ZodString;
            name: z.ZodString;
            schemaName: z.ZodString;
            startDate: z.ZodNullable<z.ZodString>;
            endDate: z.ZodNullable<z.ZodString>;
            status: z.ZodString;
            isActive: z.ZodBoolean;
        }, z.core.$strip>>>;
        createdAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        updatedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    }, z.core.$strip>;
}, z.core.$strip>;
export declare const PlatformModuleItemResponseSchema: z.ZodObject<{
    status: z.ZodOptional<z.ZodBoolean>;
    code: z.ZodOptional<z.ZodNumber>;
    message: z.ZodOptional<z.ZodString>;
    data: z.ZodObject<{
        key: z.ZodString;
        label: z.ZodString;
        enabled: z.ZodBoolean;
        default: z.ZodBoolean;
    }, z.core.$strip>;
}, z.core.$strip>;
export declare const PlatformCompanyUserSchema: z.ZodObject<{
    id: z.ZodString;
    userId: z.ZodString;
    companyId: z.ZodOptional<z.ZodString>;
    role: z.ZodString;
    isDefault: z.ZodBoolean;
    status: z.ZodString;
}, z.core.$strip>;
export type PlatformCompanyUser = z.infer<typeof PlatformCompanyUserSchema>;
export declare const PlatformCompanyUserCreateSchema: z.ZodObject<{
    userId: z.ZodString;
    role: z.ZodOptional<z.ZodString>;
    isDefault: z.ZodOptional<z.ZodBoolean>;
    status: z.ZodOptional<z.ZodEnum<{
        active: "active";
        inactive: "inactive";
    }>>;
}, z.core.$strip>;
export type PlatformCompanyUserCreateInput = z.infer<typeof PlatformCompanyUserCreateSchema>;
export declare const PlatformCompanyUserListResponseSchema: z.ZodObject<{
    status: z.ZodOptional<z.ZodBoolean>;
    code: z.ZodOptional<z.ZodNumber>;
    message: z.ZodOptional<z.ZodString>;
    data: z.ZodArray<z.ZodObject<{
        id: z.ZodString;
        userId: z.ZodString;
        companyId: z.ZodOptional<z.ZodString>;
        role: z.ZodString;
        isDefault: z.ZodBoolean;
        status: z.ZodString;
    }, z.core.$strip>>;
}, z.core.$strip>;
export declare const PlatformCompanyUserItemResponseSchema: z.ZodObject<{
    status: z.ZodOptional<z.ZodBoolean>;
    code: z.ZodOptional<z.ZodNumber>;
    message: z.ZodOptional<z.ZodString>;
    data: z.ZodObject<{
        id: z.ZodString;
        userId: z.ZodString;
        companyId: z.ZodOptional<z.ZodString>;
        role: z.ZodString;
        isDefault: z.ZodBoolean;
        status: z.ZodString;
    }, z.core.$strip>;
}, z.core.$strip>;
export declare const PlatformCompanyModuleSchema: z.ZodObject<{
    module: z.ZodString;
    label: z.ZodString;
    tenantEnabled: z.ZodBoolean;
    companyEnabled: z.ZodNullable<z.ZodBoolean>;
    effectiveEnabled: z.ZodBoolean;
}, z.core.$strip>;
export type PlatformCompanyModule = z.infer<typeof PlatformCompanyModuleSchema>;
export declare const PlatformCompanyModuleListResponseSchema: z.ZodObject<{
    status: z.ZodOptional<z.ZodBoolean>;
    code: z.ZodOptional<z.ZodNumber>;
    message: z.ZodOptional<z.ZodString>;
    data: z.ZodArray<z.ZodObject<{
        module: z.ZodString;
        label: z.ZodString;
        tenantEnabled: z.ZodBoolean;
        companyEnabled: z.ZodNullable<z.ZodBoolean>;
        effectiveEnabled: z.ZodBoolean;
    }, z.core.$strip>>;
}, z.core.$strip>;
export declare const PlatformCompanyModuleUpdateResponseSchema: z.ZodObject<{
    status: z.ZodOptional<z.ZodBoolean>;
    code: z.ZodOptional<z.ZodNumber>;
    message: z.ZodOptional<z.ZodString>;
    data: z.ZodObject<{
        module: z.ZodString;
        companyId: z.ZodString;
        isEnabled: z.ZodBoolean;
    }, z.core.$strip>;
}, z.core.$strip>;
export declare const PlatformUserListResponseSchema: z.ZodObject<{
    status: z.ZodOptional<z.ZodBoolean>;
    code: z.ZodOptional<z.ZodNumber>;
    message: z.ZodOptional<z.ZodString>;
    data: z.ZodArray<z.ZodObject<{
        id: z.ZodString;
        name: z.ZodString;
        email: z.ZodString;
        role: z.ZodEnum<{
            admin: "admin";
            developer: "developer";
            maintainer: "maintainer";
        }>;
        isActive: z.ZodBoolean;
        emailVerifiedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        createdAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        updatedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    }, z.core.$strip>>;
}, z.core.$strip>;
export declare const PlatformUserItemResponseSchema: z.ZodObject<{
    status: z.ZodOptional<z.ZodBoolean>;
    code: z.ZodOptional<z.ZodNumber>;
    message: z.ZodOptional<z.ZodString>;
    data: z.ZodObject<{
        id: z.ZodString;
        name: z.ZodString;
        email: z.ZodString;
        role: z.ZodEnum<{
            admin: "admin";
            developer: "developer";
            maintainer: "maintainer";
        }>;
        isActive: z.ZodBoolean;
        emailVerifiedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        createdAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        updatedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    }, z.core.$strip>;
}, z.core.$strip>;
//# sourceMappingURL=platform-user.d.ts.map