import { z } from 'zod'

export const apiEnvelopeSchema = z.object({
  status: z.boolean(),
  code: z.number().optional(),
  message: z.string().optional(),
  data: z.unknown(),
})

export const payrollRunSchema = z
  .object({
    id: z.string(),
    pay_period: z.string(),
    status: z.string(),
    total_gross: z.coerce.number(),
    total_deductions: z.coerce.number(),
    total_net_pay: z.coerce.number(),
    total_employer_contrib: z.coerce.number().optional(),
    processed_by: z.string().nullable().optional(),
    approved_by: z.string().nullable().optional(),
    finalized_by: z.string().nullable().optional(),
    payroll_voucher_id: z.string().nullable().optional(),
    payment_voucher_id: z.string().nullable().optional(),
    void_reason: z.string().nullable().optional(),
  })
  .passthrough()

export const payrollRunListSchema = z.array(payrollRunSchema)

export const payslipItemSchema = z
  .object({
    id: z.string(),
    pay_head_id: z.string(),
    pay_head_type: z.string().nullable().optional(),
    computed_amount: z.coerce.number(),
    payHead: z
      .object({
        id: z.string(),
        name: z.string(),
        code: z.string().optional(),
      })
      .passthrough()
      .nullable()
      .optional(),
  })
  .passthrough()

export const payslipSchema = z
  .object({
    id: z.string(),
    payroll_run_id: z.string(),
    employee_id: z.string(),
    paid_days: z.coerce.number(),
    lop_days: z.coerce.number(),
    gross_earnings: z.coerce.number(),
    total_deductions: z.coerce.number(),
    net_pay: z.coerce.number(),
    employer_contributions: z.coerce.number().optional(),
    payment_status: z.string().optional(),
    employee: z
      .object({
        id: z.string(),
        employee_code: z.string().optional(),
        first_name: z.string().optional(),
        last_name: z.string().nullable().optional(),
      })
      .passthrough()
      .nullable()
      .optional(),
    items: z.array(payslipItemSchema).optional(),
  })
  .passthrough()

export const payrollRunDetailSchema = payrollRunSchema
  .extend({
    payslips: z.array(payslipSchema).optional(),
  })
  .passthrough()

export const payslipListSchema = z.array(payslipSchema)

export const payrollDisbursementSchema = z
  .object({
    run: payrollRunSchema,
    neftCsv: z.string().nullable().optional(),
  })
  .passthrough()

export const auditLogSchema = z.object({
  id: z.string(),
  entity_type: z.string(),
  entity_id: z.string(),
  pay_period: z.string().nullable().optional(),
  action: z.string(),
  performed_by: z.string(),
  performed_at: z.string(),
  reason: z.string().nullable().optional(),
  old_values: z.string().nullable().optional(),
  new_values: z.string().nullable().optional(),
})
export const auditLogListSchema = z.array(auditLogSchema)

export const payrollEmployeeSchema = z
  .object({
    id: z.string(),
    employee_code: z.string(),
    first_name: z.string(),
    last_name: z.string().nullable().optional(),
    pan: z.string().nullable().optional(),
    work_state: z.string().nullable().optional(),
    bank_account_no: z.string().nullable().optional(),
    ifsc_code: z.string().nullable().optional(),
    tax_regime: z.string().nullable().optional(),
    status: z.string().optional(),
    is_pf_applicable: z.union([z.boolean(), z.coerce.number()]).nullable().optional(),
    is_esi_applicable: z.union([z.boolean(), z.coerce.number()]).nullable().optional(),
    is_pt_applicable: z.union([z.boolean(), z.coerce.number()]).nullable().optional(),
  })
  .passthrough()
export const payrollEmployeeListSchema = z.array(payrollEmployeeSchema)

export const payHeadSchema = z
  .object({
    id: z.string(),
    name: z.string(),
    code: z.string(),
    pay_head_type: z.string(),
    calculation_type: z.string(),
    formula_expression: z.string().nullable().optional(),
    sort_order: z.coerce.number().optional(),
    is_active: z.union([z.boolean(), z.coerce.number()]).nullable().optional(),
  })
  .passthrough()
export const payHeadListSchema = z.array(payHeadSchema)

export const attendanceSummarySchema = z
  .object({
    id: z.string(),
    employee_id: z.string(),
    pay_period: z.string(),
    calendar_days: z.coerce.number(),
    paid_days: z.coerce.number(),
    lop_days: z.coerce.number(),
    overtime_hours: z.coerce.number(),
    is_locked: z.union([z.boolean(), z.coerce.number()]).nullable().optional(),
  })
  .passthrough()
export const attendanceSummaryListSchema = z.array(attendanceSummarySchema)

export const salaryStructureItemSchema = z
  .object({
    id: z.string().optional(),
    pay_head_id: z.string(),
    amount_or_rate: z.coerce.number(),
    override_formula: z.string().nullable().optional(),
    payHead: z.object({ id: z.string(), name: z.string(), code: z.string().optional() }).passthrough().nullable().optional(),
  })
  .passthrough()

export const salaryStructureSchema = z
  .object({
    id: z.string(),
    employee_id: z.string(),
    effective_from: z.string(),
    ctc_monthly: z.coerce.number(),
    remarks: z.string().nullable().optional(),
    employee: payrollEmployeeSchema.nullable().optional(),
    items: z.array(salaryStructureItemSchema).optional(),
  })
  .passthrough()
export const salaryStructureListSchema = z.array(salaryStructureSchema)

export const employeeLoanSchema = z
  .object({
    id: z.string(),
    employee_id: z.string(),
    principal_amount: z.coerce.number(),
    emi_amount: z.coerce.number(),
    balance_amount: z.coerce.number(),
    start_period: z.string(),
    status: z.string().optional(),
  })
  .passthrough()
export const employeeLoanListSchema = z.array(employeeLoanSchema)

export const statutorySlabSchema = z
  .object({
    id: z.string(),
    tax_type: z.string(),
    state_name: z.string().nullable().optional(),
    effective_from: z.string(),
    min_amount: z.coerce.number(),
    max_amount: z.coerce.number().nullable().optional(),
    tax_rate_percent: z.coerce.number(),
    flat_tax_amount: z.coerce.number(),
    wage_ceiling: z.coerce.number().nullable().optional(),
  })
  .passthrough()
export const statutorySlabListSchema = z.array(statutorySlabSchema)

export const departmentSchema = z.object({ id: z.string(), name: z.string() }).passthrough()
export const departmentListSchema = z.array(departmentSchema)
export const designationSchema = z.object({ id: z.string(), name: z.string() }).passthrough()
export const designationListSchema = z.array(designationSchema)
export const attendanceTypeSchema = z
  .object({
    id: z.string(),
    name: z.string(),
    code: z.string(),
    attendance_category: z.string().optional(),
    unit: z.string().optional(),
    pay_multiplier: z.coerce.number().optional(),
  })
  .passthrough()
export const attendanceTypeListSchema = z.array(attendanceTypeSchema)

export const gstLineSchema = z.object({
  hsnSacCode: z.string().optional(),
  taxabilityType: z.string().optional(),
  taxSource: z.string().optional(),
  taxSlabId: z.string().nullable().optional(),
  override: z.boolean().optional(),
  taxableValue: z.coerce.number(),
  igstRate: z.coerce.number().optional(),
  igstAmount: z.coerce.number(),
  cgstRate: z.coerce.number().optional(),
  cgstAmount: z.coerce.number(),
  sgstRate: z.coerce.number().optional(),
  sgstAmount: z.coerce.number(),
  cessRate: z.coerce.number().optional(),
  cessAmount: z.coerce.number(),
  total: z.coerce.number().optional(),
  isReverseCharge: z.boolean().optional(),
})

export const gstResultSchema = z.object({
  supplierStateCode: z.string().nullable().optional(),
  placeOfSupplyStateCode: z.string().nullable().optional(),
  registrationType: z.string().optional(),
  isInterState: z.boolean(),
  lines: z.array(gstLineSchema),
  totals: z.object({
    taxableValue: z.coerce.number(),
    igst: z.coerce.number(),
    cgst: z.coerce.number(),
    sgst: z.coerce.number(),
    cess: z.coerce.number(),
    grandTotal: z.coerce.number(),
  }),
  rcm: z
    .object({
      igst: z.coerce.number(),
      cgst: z.coerce.number(),
      sgst: z.coerce.number(),
      cess: z.coerce.number(),
      total: z.coerce.number(),
    })
    .optional(),
})

export const batchStockSchema = z.object({
  itemBatchId: z.string(),
  batchNo: z.string(),
  stockItemId: z.string().optional(),
  expiryDate: z.string().nullable().optional(),
  mrp: z.coerce.number().optional(),
  saleRate: z.coerce.number().optional(),
  availableQty: z.coerce.number(),
  status: z.string().optional(),
})
export const batchStockListSchema = z.array(batchStockSchema)

export const taxRegistrationSchema = z
  .object({
    id: z.string(),
    gstin: z.string().nullable().optional(),
    state_code: z.string().nullable().optional(),
    registration_type: z.string().nullable().optional(),
    tan_number: z.string().nullable().optional(),
    pan_number: z.string().nullable().optional(),
    einvoice_enabled: z.union([z.boolean(), z.coerce.number()]).optional(),
    ewaybill_enabled: z.union([z.boolean(), z.coerce.number()]).optional(),
    ewaybill_threshold: z.coerce.number().nullable().optional(),
    effective_from: z.string().nullable().optional(),
    is_active: z.union([z.boolean(), z.coerce.number()]).optional(),
  })
  .passthrough()
export const taxRegistrationListSchema = z.array(taxRegistrationSchema)

export const taxHsnSchema = z
  .object({
    id: z.string(),
    code: z.string(),
    code_type: z.string().nullable().optional(),
    description: z.string().nullable().optional(),
    is_active: z.union([z.boolean(), z.coerce.number()]).optional(),
  })
  .passthrough()
export const taxHsnListSchema = z.array(taxHsnSchema)

export const taxSlabSchema = z
  .object({
    id: z.string(),
    stock_item_id: z.string().nullable().optional(),
    stock_group_id: z.string().nullable().optional(),
    account_ledger_id: z.string().nullable().optional(),
    hsn_sac_id: z.string().nullable().optional(),
    taxability_type: z.string().nullable().optional(),
    effective_from: z.string().nullable().optional(),
    igst_rate: z.coerce.number().optional(),
    cgst_rate: z.coerce.number().optional(),
    sgst_rate: z.coerce.number().optional(),
    cess_rate: z.coerce.number().optional(),
    is_reverse_charge: z.union([z.boolean(), z.coerce.number()]).optional(),
  })
  .passthrough()
export const taxSlabListSchema = z.array(taxSlabSchema)

export const partyTaxProfileSchema = z
  .object({
    id: z.string(),
    account_ledger_id: z.string(),
    gstin: z.string().nullable().optional(),
    gst_registration_type: z.string().nullable().optional(),
    state_code: z.string().nullable().optional(),
    is_tds_applicable: z.union([z.boolean(), z.coerce.number()]).optional(),
    is_tcs_applicable: z.union([z.boolean(), z.coerce.number()]).optional(),
  })
  .passthrough()
export const partyTaxProfileListSchema = z.array(partyTaxProfileSchema)

export const ledgerMappingSchema = z
  .object({
    id: z.string(),
    tax_component: z.string(),
    direction: z.string(),
    rate_percent: z.coerce.number().nullable().optional(),
    account_ledger_id: z.string(),
  })
  .passthrough()
export const ledgerMappingListSchema = z.array(ledgerMappingSchema)

export const tdsSectionSchema = z
  .object({
    id: z.string(),
    tax_category: z.string().nullable().optional(),
    section_code: z.string(),
    nature_of_payment: z.string().nullable().optional(),
    effective_from: z.string().nullable().optional(),
    rate_with_pan: z.coerce.number().optional(),
    rate_without_pan: z.coerce.number().optional(),
    is_active: z.union([z.boolean(), z.coerce.number()]).optional(),
  })
  .passthrough()
export const tdsSectionListSchema = z.array(tdsSectionSchema)

export const pricingResultSchema = z.object({
  rate: z.coerce.number(),
  discountPercent: z.coerce.number(),
  discountAmount: z.coerce.number(),
  billedQty: z.coerce.number(),
  freeQty: z.coerce.number(),
  actualQty: z.coerce.number(),
  appliedSchemeId: z.string().nullable().optional(),
  priceListId: z.string().nullable().optional(),
})
