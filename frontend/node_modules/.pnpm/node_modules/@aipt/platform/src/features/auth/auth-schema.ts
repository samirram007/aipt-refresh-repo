import { z } from 'zod'

/**
 * Schemas in this file match the API request rules and resource payloads.
 * - Login: App\Modules\CentralModule\v1\Tenant\Requests\TenantLoginRequest
 * - Register: App\Modules\CentralModule\v1\Tenant\Requests\TenantRegistrationRequest
 * - Tenant: AuthRepository::tenantPayload()
 * - User: AuthRepository::userPayload()
 * - Company: CompanyService::companyPayload()
 * - Domain: TenantDomainResource
 * - Tenant details: CompanyProfileController::show()
 */

// TenantLoginRequest rules
export const loginSchema = z.object({
  email: z.string().trim().min(1, 'Email is required.').email('The email must be a valid email address.').max(255, 'Email is too long.'),
  password: z.string().min(6, 'The password must have at least 6 characters.'),
})

export type LoginValues = z.infer<typeof loginSchema>

// TenantRegistrationRequest / UserRegistrationRequest rules
export const registerSchema = z
  .object({
    name: z.string().trim().min(1, 'The name field is required.').max(255, 'Name is too long.'),
    email: z.string().trim().min(1, 'The email field is required.').email('The email must be a valid email address.').max(255, 'Email is too long.'),
    password: z.string().min(6, 'The password must have at least 6 characters.'),
    passwordConfirmation: z.string().min(1, 'The confirm password field is required.'),
  })
  .refine((values) => values.password === values.passwordConfirmation, {
    message: 'The password and confirm password must match.',
    path: ['passwordConfirmation'],
  })

export type RegisterValues = z.infer<typeof registerSchema>

// AuthRepository::userPayload()
export const userSchema = z.object({
  id: z.string(),
  name: z.string(),
  email: z.string(),
  role: z.string().nullable().optional(), 
  createdAt: z.string().nullable().optional(),
})

export type AuthUser = z.infer<typeof userSchema>

// AuthRepository::tenantPayload()
// `domain` is the primary domain for the tenant.
export const tenantSchema = z.object({
  id: z.string(),
  name: z.string(),
  slug: z.string().nullable().optional(),
  email: z.string().nullable().optional(),
  subdomain: z.string().nullable().optional(),
  tenantDatabase: z.string().nullable().optional(),
  schemaName: z.string().nullable().optional(),
  plan: z.string().nullable().optional(),
  status: z.string().nullable().optional(),
  fiscalYear: z.union([z.number(), z.string()]).nullable().optional(),
  ownerName: z.string().nullable().optional(),
  ownerEmail: z.string().nullable().optional(),
  domain: z.string().nullable().optional(),
  domainUrl: z.string().nullable().optional(),
  role: z.string().nullable().optional(),
  createdAt: z.string().nullable().optional(),
})

export type Tenant = z.infer<typeof tenantSchema>

// CompanyService::companyPayload() fiscalYears item
export const fiscalYearSchema = z.object({
  id: z.string(),
  name: z.string(),
  startDate: z.string().nullable(),
  endDate: z.string().nullable(),
  status: z.string().nullable(),
})

export type FiscalYear = z.infer<typeof fiscalYearSchema>

const domainValueSchema = z
  .string()
  .trim()
  .max(253, 'Domain is too long.')
  .regex(
    /^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,}$/i,
    'Enter a valid domain, for example portal.example.com.'
  )

// TenantDomainResource
export const domainSchema = z.object({
  id: z.string(),
  tenantId: z.string(),
  companyId: z.string().nullable().optional(),
  domain: z.string(),
  isPrimary: z.boolean(),
  status: z.string(),
  verifiedAt: z.string().nullable().optional(),
  createdAt: z.string().nullable().optional(),
  updatedAt: z.string().nullable().optional(),
})

export type TenantDomain = z.infer<typeof domainSchema>

// CompanyService::companyPayload()
export const companySchema = z.object({
  id: z.string(),
  tenantId: z.string(),
  name: z.string(),
  code: z.string(),
  currency: z.string().nullable(),
  isActive: z.boolean(),
  isDeleted: z.boolean().optional(),
  deletedAt: z.string().nullable().optional(),
  subdomain: z.string().nullable(),
  domain: z.string().nullable(),
  databaseName: z.string().nullable().optional(),
  schemaName: z.string().nullable().optional(),
  timezone: z.string().nullable().optional(),
  databaseTimezone: z.string().nullable().optional(),
  suggestedDatabaseName: z.string().nullable().optional(),
  fiscalYears: z.array(fiscalYearSchema).optional(),
  createdAt: z.string().nullable().optional(),
  updatedAt: z.string().nullable().optional(),
})

export type Company = z.infer<typeof companySchema>

export const companyListSchema = z.array(companySchema)

// CompanyModuleController index/update payload
export const companyModuleSchema = z.object({
  key: z.string(),
  label: z.string(),
  tenantEnabled: z.boolean().optional(),
  enabled: z.boolean(),
  default: z.boolean().optional(),
})

export type CompanyModule = z.infer<typeof companyModuleSchema>

export const companyModuleListSchema = z.array(companyModuleSchema)

// CompanyController::store() rules
export const companyFormSchema = z.object({
  name: z.string().trim().min(1, 'Company name is required.').max(255, 'Company name is too long.'),
  code: z.string().trim().min(1, 'Code is required.').max(20, 'Code must be 20 characters or less.'),
  currency: z.string().trim().min(1, 'Currency is required.'),
  domain: domainValueSchema.optional().or(z.literal('')),

})

export type CompanyFormValues = z.infer<typeof companyFormSchema>

// TenantDomainController::store() rules
export const domainFormSchema = z.object({
  domain: domainValueSchema.min(1, 'Domain is required.'),
})

export type DomainFormValues = z.infer<typeof domainFormSchema>

// CompanyProfileController::show() payload
export const tenantDetailsSchema = tenantSchema
  .extend({
    domains: z.array(domainSchema),
    companies: z.array(companySchema),
  })
  .passthrough()

export type TenantDetails = z.infer<typeof tenantDetailsSchema>

// TenantModuleController update() rules and payload
export const moduleKeySchema = z
  .string()
  .trim()
  .min(1, 'Module key is required.')
  .max(50, 'Module key is too long.')
  .regex(/^[a-z0-9][a-z0-9_-]*$/, 'Use lowercase letters, numbers, dashes or underscores.')

export const moduleSchema = z.object({
  key: z.string(),
  label: z.string(),
  enabled: z.boolean(),
  default: z.boolean(),
})

export type TenantModule = z.infer<typeof moduleSchema>

export const moduleListSchema = z.array(moduleSchema)

export const addModuleSchema = z.object({
  key: moduleKeySchema,
})

export type AddModuleValues = z.infer<typeof addModuleSchema>

// AuthController::changePassword() rules
export const changePasswordSchema = z
  .object({
    currentPassword: z.string().min(1, 'Current password is required.'),
    newPassword: z.string().min(6, 'The new password must have at least 6 characters.'),
    newPasswordConfirmation: z.string().min(1, 'The confirm password field is required.'),
  })
  .refine((values) => values.newPassword === values.newPasswordConfirmation, {
    message: 'The password and confirm password must match.',
    path: ['newPasswordConfirmation'],
  })

export type ChangePasswordValues = z.infer<typeof changePasswordSchema>

// CurrencyController index item
export const currencySchema = z
  .object({
    id: z.string().optional(),
    code: z.string(),
    name: z.string(),
    symbol: z.string().nullable().optional(),
  })
  .passthrough()

export type CurrencyOption = z.infer<typeof currencySchema>
