import { z } from 'zod';

export const PlatformUserRoleSchema = z.enum(['admin', 'developer', 'maintainer']);
export type PlatformUserRole = z.infer<typeof PlatformUserRoleSchema>;

export const PlatformUserSchema = z.object({
  id: z.string(),
  name: z.string(),
  email: z.string().email(),
  role: PlatformUserRoleSchema,
  isActive: z.boolean(),
  emailVerifiedAt: z.string().nullable().optional(),
  createdAt: z.string().nullable().optional(),
  updatedAt: z.string().nullable().optional(),
});
export type PlatformUser = z.infer<typeof PlatformUserSchema>;

export const PlatformUserLoginSchema = z.object({
  email: z.string().trim().email('Invalid email address'),
  password: z.string().min(6, 'Password must be at least 6 characters'),
});
export type PlatformUserLoginInput = z.infer<typeof PlatformUserLoginSchema>;

export const PlatformUserLoginResponseSchema = z.object({
  status: z.boolean().optional(),
  code: z.number().optional(),
  message: z.string().optional(),
  token: z.string().min(1),
  admin: PlatformUserSchema,
});
export type PlatformUserLoginResponse = z.infer<typeof PlatformUserLoginResponseSchema>;

export const PlatformUserMeResponseSchema = z.object({
  status: z.boolean().optional(),
  code: z.number().optional(),
  message: z.string().optional(),
  admin: PlatformUserSchema,
});

export const PlatformDomainSchema = z.object({
  id: z.string(),
  organizationId: z.string(),
  domain: z.string(),
  isPrimary: z.boolean(),
  status: z.string(),
  verifiedAt: z.string().nullable(),
  createdAt: z.string().nullable(),
  updatedAt: z.string().nullable(),
});
export type PlatformDomain = z.infer<typeof PlatformDomainSchema>;

export const PlatformFiscalYearSchema = z.object({
  id: z.string(),
  name: z.string(),
  schemaName: z.string(),
  startDate: z.string().nullable(),
  endDate: z.string().nullable(),
  status: z.string(),
  isActive: z.boolean(),
});
export type PlatformFiscalYear = z.infer<typeof PlatformFiscalYearSchema>;

export const PlatformCompanySchema = z.object({
  id: z.string(),
  organizationId: z.string(),
  name: z.string(),
  code: z.string(),
  currency: z.string(),
  isActive: z.boolean(),
  fiscalYears: z.array(PlatformFiscalYearSchema).optional(),
  createdAt: z.string().nullable().optional(),
  updatedAt: z.string().nullable().optional(),
});
export type PlatformCompany = z.infer<typeof PlatformCompanySchema>;

export const PlatformModuleSchema = z.object({
  key: z.string(),
  label: z.string(),
  enabled: z.boolean(),
  default: z.boolean(),
});
export type PlatformModule = z.infer<typeof PlatformModuleSchema>;

export const PlatformTenantUserSchema = z.object({
  id: z.string(),
  name: z.string(),
  email: z.string(),
  role: z.string(),
  createdAt: z.string().nullable().optional(),
});
export type PlatformTenantUser = z.infer<typeof PlatformTenantUserSchema>;

export const PlatformTenantSettingsSchema = z
  .object({
    timezone: z.string().nullable().optional(),
    invoiceFooter: z.string().nullable().optional(),
    locale: z.string().nullable().optional(),
    currency: z.string().nullable().optional(),
  })
  .passthrough()
  .nullable()
  .optional();
export type PlatformTenantSettings = z.infer<typeof PlatformTenantSettingsSchema>;

export const PlatformOrganizationSummarySchema = z.object({
  id: z.string(),
  name: z.string(),
  slug: z.string(),
  subdomain: z.string().nullable(),
  tenantDatabase: z.string().nullable(),
  schemaName: z.string().nullable(),
  plan: z.string().nullable(),
  status: z.string().nullable(),
  fiscalYear: z.number().nullable(),
  settings: PlatformTenantSettingsSchema,
  ownerName: z.string().nullable(),
  ownerEmail: z.string().nullable(),
  primaryDomain: z.string().nullable(),
  domainsCount: z.number(),
  companiesCount: z.number(),
  enabledModulesCount: z.number(),
  createdAt: z.string().nullable().optional(),
  updatedAt: z.string().nullable().optional(),
});
export type PlatformOrganizationSummary = z.infer<typeof PlatformOrganizationSummarySchema>;

export const PlatformOrganizationDetailSchema = PlatformOrganizationSummarySchema.extend({
  domains: z.array(PlatformDomainSchema),
  companies: z.array(PlatformCompanySchema),
  modules: z.array(PlatformModuleSchema),
  tenantUsers: z.array(PlatformTenantUserSchema),
});
export type PlatformOrganizationDetail = z.infer<typeof PlatformOrganizationDetailSchema>;

export const PlatformOrganizationListMetaSchema = z.object({
  currentPage: z.number(),
  lastPage: z.number(),
  perPage: z.number(),
  total: z.number(),
});
export type PlatformOrganizationListMeta = z.infer<typeof PlatformOrganizationListMetaSchema>;

export const PlatformOrganizationListResponseSchema = z.object({
  status: z.boolean().optional(),
  code: z.number().optional(),
  message: z.string().optional(),
  data: z.array(PlatformOrganizationSummarySchema),
  meta: PlatformOrganizationListMetaSchema,
});
export type PlatformOrganizationListResponse = z.infer<typeof PlatformOrganizationListResponseSchema>;

export const PlatformOrganizationDetailResponseSchema = z.object({
  status: z.boolean().optional(),
  code: z.number().optional(),
  message: z.string().optional(),
  data: PlatformOrganizationDetailSchema,
});
export type PlatformOrganizationDetailResponse = z.infer<typeof PlatformOrganizationDetailResponseSchema>;

export const PlatformDashboardSchema = z.object({
  stats: z.object({
    companiesTotal: z.number(),
    companiesActive: z.number(),
    companiesSuspended: z.number(),
    companiesProvisioning: z.number(),
    domainsTotal: z.number(),
    subCompaniesTotal: z.number(),
    modulesEnabled: z.number(),
    fiscalYearsTotal: z.number(),
    fiscalYearsOpen: z.number(),
    platformAdminsTotal: z.number(),
  }),
  recentCompanies: z.array(PlatformOrganizationSummarySchema),
});
export type PlatformDashboard = z.infer<typeof PlatformDashboardSchema>;

export const PlatformDashboardResponseSchema = z.object({
  status: z.boolean().optional(),
  code: z.number().optional(),
  message: z.string().optional(),
  data: PlatformDashboardSchema,
});

export const PlatformOrganizationUpdateSchema = z.object({
  name: z.string().trim().min(1).max(255).optional(),
  plan: z.string().trim().max(50).nullable().optional(),
  status: z.enum(['active', 'suspended']).optional(),
  fiscalYear: z.coerce.number().int().min(1900).max(2200).nullable().optional(),
  settings: z
    .object({
      timezone: z.string().trim().max(64).nullable().optional(),
      invoiceFooter: z.string().trim().max(255).nullable().optional(),
      locale: z.string().trim().max(16).nullable().optional(),
      currency: z.string().trim().max(8).nullable().optional(),
    })
    .optional(),
  ownerName: z.string().trim().max(255).nullable().optional(),
  ownerEmail: z.string().trim().email('Invalid email address').max(255).nullable().optional().or(z.literal('')),
});
export type PlatformOrganizationUpdateInput = z.infer<typeof PlatformOrganizationUpdateSchema>;

export const PlatformOrganizationCreateSchema = z.object({
  name: z.string().trim().min(2, 'Tenant name is required').max(255),
  slug: z
    .string()
    .trim()
    .min(2, 'Slug is required')
    .max(100)
    .regex(/^[a-z0-9]+(?:-[a-z0-9]+)*$/, 'Use lowercase letters, numbers and dashes'),
  plan: z.string().trim().max(50).optional(),
  fiscalYear: z.coerce.number().int().min(2000).max(2100).optional(),
  ownerName: z.string().trim().min(2, 'Owner name is required').max(255),
  ownerEmail: z.string().trim().email('Invalid owner email').max(255),
  ownerPassword: z.string().min(8, 'Password must be at least 8 characters').max(100).optional().or(z.literal('')),
  domain: z.string().trim().max(253).optional().or(z.literal('')),
});
export type PlatformOrganizationCreateInput = z.infer<typeof PlatformOrganizationCreateSchema>;

export const PlatformFiscalYearCreateSchema = z.object({
  year: z.coerce.number().int().min(2000, 'Year is too small').max(2100, 'Year is too large'),
});
export type PlatformFiscalYearCreateInput = z.infer<typeof PlatformFiscalYearCreateSchema>;

export const PlatformFiscalYearUpdateSchema = z.object({
  status: z.enum(['open', 'closed']).optional(),
  isActive: z.boolean().optional(),
});
export type PlatformFiscalYearUpdateInput = z.infer<typeof PlatformFiscalYearUpdateSchema>;

export const PlatformFiscalYearItemResponseSchema = z.object({
  status: z.boolean().optional(),
  code: z.number().optional(),
  message: z.string().optional(),
  data: PlatformFiscalYearSchema,
});

export const PlatformDomainCreateSchema = z.object({
  domain: z
    .string()
    .trim()
    .min(3, 'Domain is required')
    .max(253, 'Domain is too long')
    .regex(
      /^(?=.{1,253}$)([a-z0-9]([a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,}$/i,
      'Enter a valid domain, for example portal.example.com',
    ),
});
export type PlatformDomainCreateInput = z.infer<typeof PlatformDomainCreateSchema>;

export const PlatformCompanyCreateSchema = z.object({
  name: z.string().trim().min(1, 'Company name is required').max(255),
  code: z.string().trim().min(1, 'Code is required').max(50),
  currency: z.string().trim().length(3, 'Use a 3-letter currency code').optional(),
  isActive: z.boolean().optional(),
});
export type PlatformCompanyCreateInput = z.infer<typeof PlatformCompanyCreateSchema>;

export const PlatformCompanyUpdateSchema = z.object({
  name: z.string().trim().min(1).max(255).optional(),
  code: z.string().trim().min(1).max(50).optional(),
  currency: z.string().trim().length(3).optional(),
  isActive: z.boolean().optional(),
});
export type PlatformCompanyUpdateInput = z.infer<typeof PlatformCompanyUpdateSchema>;

export const PlatformUserCreateSchema = z.object({
  name: z.string().trim().min(2, 'Name must be at least 2 characters').max(255),
  email: z.string().trim().email('Invalid email address').max(255),
  role: PlatformUserRoleSchema.optional(),
  password: z.string().min(8, 'Password must be at least 8 characters'),
  isActive: z.boolean().optional(),
});
export type PlatformUserCreateInput = z.infer<typeof PlatformUserCreateSchema>;

export const PlatformUserUpdateSchema = z.object({
  name: z.string().trim().min(2, 'Name must be at least 2 characters').max(255).optional(),
  email: z.string().trim().email('Invalid email address').max(255).optional(),
  role: PlatformUserRoleSchema.optional(),
  password: z.string().min(8, 'Password must be at least 8 characters').optional(),
  isActive: z.boolean().optional(),
});
export type PlatformUserUpdateInput = z.infer<typeof PlatformUserUpdateSchema>;

export const PlatformDomainItemResponseSchema = z.object({
  status: z.boolean().optional(),
  code: z.number().optional(),
  message: z.string().optional(),
  data: PlatformDomainSchema,
});

export const PlatformCompanyItemResponseSchema = z.object({
  status: z.boolean().optional(),
  code: z.number().optional(),
  message: z.string().optional(),
  data: PlatformCompanySchema,
});

export const PlatformModuleItemResponseSchema = z.object({
  status: z.boolean().optional(),
  code: z.number().optional(),
  message: z.string().optional(),
  data: PlatformModuleSchema,
});

export const PlatformCompanyUserSchema = z.object({
  id: z.string(),
  userId: z.string(),
  companyId: z.string().optional(),
  role: z.string(),
  isDefault: z.boolean(),
  status: z.string(),
});
export type PlatformCompanyUser = z.infer<typeof PlatformCompanyUserSchema>;

export const PlatformCompanyUserCreateSchema = z.object({
  userId: z.string().uuid('Select a tenant user'),
  role: z.string().trim().min(1).max(50).optional(),
  isDefault: z.boolean().optional(),
  status: z.enum(['active', 'inactive']).optional(),
});
export type PlatformCompanyUserCreateInput = z.infer<typeof PlatformCompanyUserCreateSchema>;

export const PlatformCompanyUserListResponseSchema = z.object({
  status: z.boolean().optional(),
  code: z.number().optional(),
  message: z.string().optional(),
  data: z.array(PlatformCompanyUserSchema),
});

export const PlatformCompanyUserItemResponseSchema = z.object({
  status: z.boolean().optional(),
  code: z.number().optional(),
  message: z.string().optional(),
  data: PlatformCompanyUserSchema,
});

export const PlatformCompanyModuleSchema = z.object({
  module: z.string(),
  label: z.string(),
  tenantEnabled: z.boolean(),
  companyEnabled: z.boolean().nullable(),
  effectiveEnabled: z.boolean(),
});
export type PlatformCompanyModule = z.infer<typeof PlatformCompanyModuleSchema>;

export const PlatformCompanyModuleListResponseSchema = z.object({
  status: z.boolean().optional(),
  code: z.number().optional(),
  message: z.string().optional(),
  data: z.array(PlatformCompanyModuleSchema),
});

export const PlatformCompanyModuleUpdateResponseSchema = z.object({
  status: z.boolean().optional(),
  code: z.number().optional(),
  message: z.string().optional(),
  data: z.object({
    module: z.string(),
    companyId: z.string(),
    isEnabled: z.boolean(),
  }),
});

export const PlatformUserListResponseSchema = z.object({
  status: z.boolean().optional(),
  code: z.number().optional(),
  message: z.string().optional(),
  data: z.array(PlatformUserSchema),
});

export const PlatformUserItemResponseSchema = z.object({
  status: z.boolean().optional(),
  code: z.number().optional(),
  message: z.string().optional(),
  data: PlatformUserSchema,
});
