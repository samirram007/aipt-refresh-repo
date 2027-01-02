import { api } from '@aipt/shared'
import {
  apiEnvelopeSchema,
  attendanceSummaryListSchema,
  attendanceSummarySchema,
  attendanceTypeListSchema,
  attendanceTypeSchema,
  auditLogListSchema,
  batchStockListSchema,
  departmentListSchema,
  departmentSchema,
  designationListSchema,
  designationSchema,
  employeeLoanListSchema,
  employeeLoanSchema,
  gstResultSchema,
  ledgerMappingListSchema,
  ledgerMappingSchema,
  partyTaxProfileListSchema,
  partyTaxProfileSchema,
  tdsSectionListSchema,
  tdsSectionSchema,
  taxHsnListSchema,
  taxHsnSchema,
  taxRegistrationListSchema,
  taxRegistrationSchema,
  taxSlabListSchema,
  taxSlabSchema,
  payHeadListSchema,
  payHeadSchema,
  payrollDisbursementSchema,
  payrollEmployeeListSchema,
  payrollEmployeeSchema,
  payrollRunDetailSchema,
  payrollRunListSchema,
  payrollRunSchema,
  payslipListSchema,
  payslipSchema,
  pricingResultSchema,
  salaryStructureListSchema,
  salaryStructureSchema,
  statutorySlabListSchema,
  statutorySlabSchema,
} from './schemas'

function unwrap<T>(data: unknown, schema: { parse: (value: unknown) => T }): T {
  const envelope = apiEnvelopeSchema.parse(data)
  return schema.parse(envelope.data)
}

async function request<T>(method: 'get' | 'post' | 'patch' | 'delete', url: string, schema: { parse: (value: unknown) => T }, payload?: unknown): Promise<T> {
  const response = await api.request({ method, url, data: payload })
  return unwrap(response.data, schema)
}

export const operationsApi = {
  payroll: {
    listRuns: async () => {
      const response = await api.get('/payroll/runs')
      return unwrap(response.data, payrollRunListSchema)
    },
    showRun: async (runId: string) => {
      const response = await api.get(`/payroll/runs/${runId}`)
      return unwrap(response.data, payrollRunDetailSchema)
    },
    process: async (payPeriod: string, companyId?: string | null) => {
      const response = await api.post('/payroll/runs/process', { payPeriod, companyId })
      return unwrap(response.data, payrollRunSchema)
    },
    approve: async (runId: string) => {
      const response = await api.post(`/payroll/runs/${runId}/approve`)
      return unwrap(response.data, payrollRunSchema)
    },
    finalize: async (runId: string) => {
      const response = await api.post(`/payroll/runs/${runId}/finalize`)
      return unwrap(response.data, payrollRunSchema)
    },
    disburse: async (runId: string, bankLedgerId: string) => {
      const response = await api.post(`/payroll/runs/${runId}/disburse`, { bankLedgerId })
      return unwrap(response.data, payrollDisbursementSchema)
    },
    voidRun: async (runId: string, reason: string) => {
      const response = await api.post(`/payroll/runs/${runId}/void`, { reason })
      return unwrap(response.data, payrollRunSchema)
    },
    adjustPayslip: async (payslipId: string, items: Array<{ payHeadId: string; amount: number }>, reason: string) => {
      const response = await api.patch(`/payroll/payslips/${payslipId}/adjust`, { items, reason })
      return unwrap(response.data, payslipSchema)
    },
    payslips: async (params?: { runId?: string; employeeId?: string; payPeriod?: string }) => {
      const response = await api.get('/payroll/payslips', { params })
      return unwrap(response.data, payslipListSchema)
    },
    auditLogs: async (payPeriod?: string) => {
      const response = await api.get('/payroll/audit-logs', { params: payPeriod ? { payPeriod } : undefined })
      return unwrap(response.data, auditLogListSchema)
    },
    employees: async () => {
      const response = await api.get('/payroll/employees')
      return unwrap(response.data, payrollEmployeeListSchema)
    },
    createEmployee: async (payload: Record<string, unknown>) => {
      const response = await api.post('/payroll/employees', payload)
      return unwrap(response.data, payrollEmployeeSchema)
    },
    deleteEmployee: async (id: string) => {
      await api.delete(`/payroll/employees/${id}`)
    },
    payHeads: async () => {
      const response = await api.get('/payroll/pay-heads')
      return unwrap(response.data, payHeadListSchema)
    },
    createPayHead: async (payload: Record<string, unknown>) => {
      const response = await api.post('/payroll/pay-heads', payload)
      return unwrap(response.data, payHeadSchema)
    },
    deletePayHead: async (id: string) => {
      await api.delete(`/payroll/pay-heads/${id}`)
    },
    attendance: async (payPeriod?: string) => {
      const response = await api.get('/payroll/attendance', { params: payPeriod ? { payPeriod } : undefined })
      return unwrap(response.data, attendanceSummaryListSchema)
    },
    updateAttendance: async (payload: Record<string, unknown>) => {
      const response = await api.patch('/payroll/attendance', payload)
      return unwrap(response.data, attendanceSummarySchema)
    },
    salaryStructures: async (employeeId?: string) => {
      const response = await api.get('/payroll/salary-structures', { params: employeeId ? { employeeId } : undefined })
      return unwrap(response.data, salaryStructureListSchema)
    },
    createSalaryStructure: async (employeeId: string, payload: Record<string, unknown>) => {
      const response = await api.post(`/payroll/employees/${employeeId}/salary-structures`, payload)
      return unwrap(response.data, salaryStructureSchema)
    },
    loans: async () => {
      const response = await api.get('/payroll/employee-loans')
      return unwrap(response.data, employeeLoanListSchema)
    },
    createLoan: async (payload: Record<string, unknown>) => {
      const response = await api.post('/payroll/employee-loans', payload)
      return unwrap(response.data, employeeLoanSchema)
    },
    updateLoan: async (id: string, payload: Record<string, unknown>) => {
      const response = await api.patch(`/payroll/employee-loans/${id}`, payload)
      return unwrap(response.data, employeeLoanSchema)
    },
    deleteLoan: async (id: string) => {
      await api.delete(`/payroll/employee-loans/${id}`)
    },
    statutorySlabs: async () => {
      const response = await api.get('/payroll/statutory-slabs')
      return unwrap(response.data, statutorySlabListSchema)
    },
    createStatutorySlab: async (payload: Record<string, unknown>) => {
      const response = await api.post('/payroll/statutory-slabs', payload)
      return unwrap(response.data, statutorySlabSchema)
    },
    deleteStatutorySlab: async (id: string) => {
      await api.delete(`/payroll/statutory-slabs/${id}`)
    },
    departments: async () => {
      const response = await api.get('/payroll/departments')
      return unwrap(response.data, departmentListSchema)
    },
    createDepartment: async (payload: Record<string, unknown>) => {
      const response = await api.post('/payroll/departments', payload)
      return unwrap(response.data, departmentSchema)
    },
    deleteDepartment: async (id: string) => {
      await api.delete(`/payroll/departments/${id}`)
    },
    designations: async () => {
      const response = await api.get('/payroll/designations')
      return unwrap(response.data, designationListSchema)
    },
    createDesignation: async (payload: Record<string, unknown>) => {
      const response = await api.post('/payroll/designations', payload)
      return unwrap(response.data, designationSchema)
    },
    deleteDesignation: async (id: string) => {
      await api.delete(`/payroll/designations/${id}`)
    },
    attendanceTypes: async () => {
      const response = await api.get('/payroll/attendance-types')
      return unwrap(response.data, attendanceTypeListSchema)
    },
    createAttendanceType: async (payload: Record<string, unknown>) => {
      const response = await api.post('/payroll/attendance-types', payload)
      return unwrap(response.data, attendanceTypeSchema)
    },
    deleteAttendanceType: async (id: string) => {
      await api.delete(`/payroll/attendance-types/${id}`)
    },
  },
  tax: {
    calculateGst: async (payload: {
      companyId?: string | null
      voucherDate: string
      voucherCategoryCode: string
      partyLedgerId?: string | null
      placeOfSupplyStateCode?: string | null
      lines: Array<{
        hsnCode?: string
        hsnSacCode?: string
        stockItemId?: string | null
        stockGroupId?: string | null
        accountLedgerId?: string | null
        taxabilityType?: string | null
        override?: boolean
        taxableAmount: number
        quantity: number
        unitPrice: number
        igstRate?: number
        cgstRate?: number
        sgstRate?: number
        cessRate?: number
      }>
    }) => request('post', '/tax/calculate-gst', gstResultSchema, payload),
    registrations: {
      list: () => request('get', '/tax/registrations', taxRegistrationListSchema),
      create: (payload: Record<string, unknown>) => request('post', '/tax/registrations', taxRegistrationSchema, payload),
      update: (id: string, payload: Record<string, unknown>) => request('patch', `/tax/registrations/${id}`, taxRegistrationSchema, payload),
      remove: async (id: string) => { await api.delete(`/tax/registrations/${id}`) },
    },
    hsn: {
      list: (code?: string) => request('get', '/tax/hsn-sac', taxHsnListSchema, code ? { code } : undefined),
      create: (payload: Record<string, unknown>) => request('post', '/tax/hsn-sac', taxHsnSchema, payload),
      update: (id: string, payload: Record<string, unknown>) => request('patch', `/tax/hsn-sac/${id}`, taxHsnSchema, payload),
      remove: async (id: string) => { await api.delete(`/tax/hsn-sac/${id}`) },
    },
    slabs: {
      list: () => request('get', '/tax/slabs', taxSlabListSchema),
      create: (payload: Record<string, unknown>) => request('post', '/tax/slabs', taxSlabSchema, payload),
      update: (id: string, payload: Record<string, unknown>) => request('patch', `/tax/slabs/${id}`, taxSlabSchema, payload),
      remove: async (id: string) => { await api.delete(`/tax/slabs/${id}`) },
    },
    partyProfiles: {
      list: () => request('get', '/tax/party-profiles', partyTaxProfileListSchema),
      save: (payload: Record<string, unknown>) => request('post', '/tax/party-profiles', partyTaxProfileSchema, payload),
      update: (id: string, payload: Record<string, unknown>) => request('patch', `/tax/party-profiles/${id}`, partyTaxProfileSchema, payload),
      remove: async (id: string) => { await api.delete(`/tax/party-profiles/${id}`) },
    },
    ledgerMappings: {
      list: () => request('get', '/tax/ledger-mappings', ledgerMappingListSchema),
      save: (payload: Record<string, unknown>) => request('post', '/tax/ledger-mappings', ledgerMappingSchema, payload),
      remove: async (id: string) => { await api.delete(`/tax/ledger-mappings/${id}`) },
    },
    tdsSections: {
      list: () => request('get', '/tax/tds-tcs-sections', tdsSectionListSchema),
      create: (payload: Record<string, unknown>) => request('post', '/tax/tds-tcs-sections', tdsSectionSchema, payload),
      update: (id: string, payload: Record<string, unknown>) => request('patch', `/tax/tds-tcs-sections/${id}`, tdsSectionSchema, payload),
      remove: async (id: string) => { await api.delete(`/tax/tds-tcs-sections/${id}`) },
    },
  },
  distribution: {
    expiryDashboard: async () => {
      const response = await api.get('/inventory/batches')
      return unwrap(response.data, batchStockListSchema)
    },
    calculateLine: async (payload: {
      partyLedgerId: string
      stockItemId: string
      billedQty: number
      voucherDate: string
    }) => {
      const response = await api.post('/pricing/calculate-line', payload)
      return unwrap(response.data, pricingResultSchema)
    },
  },
}
