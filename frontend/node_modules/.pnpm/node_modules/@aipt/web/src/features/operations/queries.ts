import { queryOptions } from '@tanstack/react-query'
import { operationsApi } from './api'

function hasToken(): boolean {
  return typeof localStorage !== 'undefined' && !!localStorage.getItem('token')
}

export const payrollRunsQueryOptions = () =>
  queryOptions({
    queryKey: ['operations', 'payroll', 'runs'],
    queryFn: () => operationsApi.payroll.listRuns(),
    enabled: hasToken(),
  })

export const payrollRunDetailQueryOptions = (runId: string | null) =>
  queryOptions({
    queryKey: ['operations', 'payroll', 'run', runId ?? 'none'],
    queryFn: () => operationsApi.payroll.showRun(runId as string),
    enabled: hasToken() && !!runId,
  })

export const payrollAuditQueryOptions = (payPeriod?: string) =>
  queryOptions({
    queryKey: ['operations', 'payroll', 'audit', payPeriod ?? 'all'],
    queryFn: () => operationsApi.payroll.auditLogs(payPeriod),
    enabled: hasToken(),
  })

export const payrollEmployeesQueryOptions = () =>
  queryOptions({
    queryKey: ['operations', 'payroll', 'employees'],
    queryFn: () => operationsApi.payroll.employees(),
    enabled: hasToken(),
  })

export const payrollPayHeadsQueryOptions = () =>
  queryOptions({
    queryKey: ['operations', 'payroll', 'pay-heads'],
    queryFn: () => operationsApi.payroll.payHeads(),
    enabled: hasToken(),
  })

export const payrollAttendanceQueryOptions = (payPeriod: string) =>
  queryOptions({
    queryKey: ['operations', 'payroll', 'attendance', payPeriod],
    queryFn: () => operationsApi.payroll.attendance(payPeriod || undefined),
    enabled: hasToken(),
  })

export const payrollSalaryStructuresQueryOptions = (employeeId?: string) =>
  queryOptions({
    queryKey: ['operations', 'payroll', 'salary-structures', employeeId ?? 'all'],
    queryFn: () => operationsApi.payroll.salaryStructures(employeeId || undefined),
    enabled: hasToken(),
  })

export const payrollLoansQueryOptions = () =>
  queryOptions({
    queryKey: ['operations', 'payroll', 'loans'],
    queryFn: () => operationsApi.payroll.loans(),
    enabled: hasToken(),
  })

export const payrollSlabsQueryOptions = () =>
  queryOptions({
    queryKey: ['operations', 'payroll', 'slabs'],
    queryFn: () => operationsApi.payroll.statutorySlabs(),
    enabled: hasToken(),
  })

export const payrollDepartmentsQueryOptions = () =>
  queryOptions({
    queryKey: ['operations', 'payroll', 'departments'],
    queryFn: () => operationsApi.payroll.departments(),
    enabled: hasToken(),
  })

export const payrollDesignationsQueryOptions = () =>
  queryOptions({
    queryKey: ['operations', 'payroll', 'designations'],
    queryFn: () => operationsApi.payroll.designations(),
    enabled: hasToken(),
  })

export const payrollAttendanceTypesQueryOptions = () =>
  queryOptions({
    queryKey: ['operations', 'payroll', 'attendance-types'],
    queryFn: () => operationsApi.payroll.attendanceTypes(),
    enabled: hasToken(),
  })

export const taxRegistrationsQueryOptions = () =>
  queryOptions({
    queryKey: ['operations', 'tax', 'registrations'],
    queryFn: () => operationsApi.tax.registrations.list(),
    enabled: hasToken(),
  })

export const taxHsnQueryOptions = () =>
  queryOptions({
    queryKey: ['operations', 'tax', 'hsn'],
    queryFn: () => operationsApi.tax.hsn.list(),
    enabled: hasToken(),
  })

export const taxSlabsQueryOptions = () =>
  queryOptions({
    queryKey: ['operations', 'tax', 'slabs'],
    queryFn: () => operationsApi.tax.slabs.list(),
    enabled: hasToken(),
  })

export const taxPartyProfilesQueryOptions = () =>
  queryOptions({
    queryKey: ['operations', 'tax', 'party-profiles'],
    queryFn: () => operationsApi.tax.partyProfiles.list(),
    enabled: hasToken(),
  })

export const taxLedgerMappingsQueryOptions = () =>
  queryOptions({
    queryKey: ['operations', 'tax', 'ledger-mappings'],
    queryFn: () => operationsApi.tax.ledgerMappings.list(),
    enabled: hasToken(),
  })

export const taxTdsSectionsQueryOptions = () =>
  queryOptions({
    queryKey: ['operations', 'tax', 'tds-sections'],
    queryFn: () => operationsApi.tax.tdsSections.list(),
    enabled: hasToken(),
  })

export const expiryDashboardQueryOptions = () =>
  queryOptions({
    queryKey: ['operations', 'distribution', 'expiry-dashboard'],
    queryFn: () => operationsApi.distribution.expiryDashboard(),
    enabled: hasToken(),
  })
