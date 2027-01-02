import { useState } from 'react'
import { createFileRoute } from '@tanstack/react-router'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { getApiErrorMessage, toast } from '@aipt/shared'
import { useAuth } from '../../lib/authProvider'
import { erpApi } from '../../features/erp/client'
import { operationsApi } from '../../features/operations/api'
import {
  payrollAttendanceQueryOptions,
  payrollAttendanceTypesQueryOptions,
  payrollAuditQueryOptions,
  payrollDepartmentsQueryOptions,
  payrollDesignationsQueryOptions,
  payrollEmployeesQueryOptions,
  payrollLoansQueryOptions,
  payrollPayHeadsQueryOptions,
  payrollRunDetailQueryOptions,
  payrollRunsQueryOptions,
  payrollSalaryStructuresQueryOptions,
  payrollSlabsQueryOptions,
} from '../../features/operations/queries'

export const Route = createFileRoute('/erp/payroll')({
  component: PayrollPage,
})

const inputCls = 'rounded border border-border bg-background px-2 py-1 text-sm'
const btnCls = 'rounded border border-border px-2 py-1 text-xs disabled:opacity-50'
const primaryCls = 'rounded bg-primary px-3 py-1.5 text-sm text-primary-foreground disabled:opacity-50'
const dangerCls = 'rounded border border-destructive px-2 py-1 text-xs text-destructive disabled:opacity-50'
const panelCls = 'rounded-xl border border-border bg-card p-4'

function reportApiError(err: unknown, fallback: string): string {
  const message = getApiErrorMessage(err, fallback)
  toast.error('Action failed', message)
  return message
}

function num(value: string): number {
  const parsed = Number(value)
  return Number.isFinite(parsed) ? parsed : 0
}

function employeeName(employee?: { first_name?: string; last_name?: string | null; employee_code?: string } | null): string {
  if (!employee) return '—'
  const full = `${employee.first_name ?? ''} ${employee.last_name ?? ''}`.trim()
  return full || employee.employee_code || '—'
}

function downloadCsv(filename: string, csv: string) {
  const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' })
  const url = URL.createObjectURL(blob)
  const link = document.createElement('a')
  link.href = url
  link.download = filename
  link.click()
  URL.revokeObjectURL(url)
}

function PayrollPage() {
  const [view, setView] = useState<'runs' | 'masters'>('runs')

  return (
    <div className="space-y-4">
      <div className="flex gap-2">
        <button type="button" className={view === 'runs' ? primaryCls : btnCls} onClick={() => setView('runs')}>
          Payroll runs
        </button>
        <button type="button" className={view === 'masters' ? primaryCls : btnCls} onClick={() => setView('masters')}>
          Payroll setup
        </button>
      </div>
      {view === 'runs' ? <RunsPanel /> : <MastersPanel />}
    </div>
  )
}

function RunsPanel() {
  const { company } = useAuth()
  const queryClient = useQueryClient()
  const [payPeriod, setPayPeriod] = useState(new Date().toISOString().slice(0, 7))
  const [bankLedgerId, setBankLedgerId] = useState('')
  const [reason, setReason] = useState('')
  const [error, setError] = useState('')
  const [message, setMessage] = useState('')
  const [selectedRunId, setSelectedRunId] = useState<string | null>(null)
  const [selectedPeriod, setSelectedPeriod] = useState<string | undefined>()
  const [neft, setNeft] = useState<{ runId: string; csv: string } | null>(null)
  const [adjustingPayslipId, setAdjustingPayslipId] = useState<string | null>(null)
  const [adjustHeadId, setAdjustHeadId] = useState('')
  const [adjustAmount, setAdjustAmount] = useState('')
  const [adjustReason, setAdjustReason] = useState('')

  const runsQuery = useQuery(payrollRunsQueryOptions())
  const runDetailQuery = useQuery(payrollRunDetailQueryOptions(selectedRunId))
  const auditQuery = useQuery(payrollAuditQueryOptions(selectedPeriod))
  const payHeadsQuery = useQuery(payrollPayHeadsQueryOptions())
  const ledgersQuery = useQuery({
    queryKey: ['erp', 'account-ledgers'],
    queryFn: () => erpApi.baseModules.options('account_ledgers'),
    enabled: !!localStorage.getItem('token'),
  })

  const refresh = async (runId?: string | null) => {
    await queryClient.invalidateQueries({ queryKey: ['operations', 'payroll'] })
    if (runId) {
      await queryClient.invalidateQueries({ queryKey: ['operations', 'payroll', 'run', runId] })
    }
  }

  const processMutation = useMutation({
    mutationFn: () => operationsApi.payroll.process(payPeriod, company?.id),
    onSuccess: (run) => {
      setError('')
      setMessage(`Payroll draft generated for ${run.pay_period}.`)
      toast.success('Payroll draft generated', run.pay_period)
      setSelectedRunId(run.id)
      refresh(run.id)
    },
    onError: (err) => setError(reportApiError(err, 'Could not process payroll')),
  })

  const actionMutation = useMutation({
    mutationFn: async (input: { action: 'approve' | 'finalize' | 'disburse' | 'void'; runId: string }) => {
      if (input.action === 'approve') return { run: await operationsApi.payroll.approve(input.runId) }
      if (input.action === 'finalize') return { run: await operationsApi.payroll.finalize(input.runId) }
      if (input.action === 'disburse') return operationsApi.payroll.disburse(input.runId, bankLedgerId)
      return { run: await operationsApi.payroll.voidRun(input.runId, reason) }
    },
    onSuccess: (result, input) => {
      setError('')
      setMessage(`Payroll run ${input.action} completed.`)
      toast.success('Payroll updated', `Run ${input.action} completed.`)
      if (input.action === 'disburse' && 'neftCsv' in result && result.neftCsv) {
        setNeft({ runId: input.runId, csv: result.neftCsv })
      }
      setSelectedRunId(input.runId)
      refresh(input.runId)
    },
    onError: (err) => setError(reportApiError(err, 'Payroll action failed')),
  })

  const adjustMutation = useMutation({
    mutationFn: async (payslipId: string) =>
      operationsApi.payroll.adjustPayslip(payslipId, [{ payHeadId: adjustHeadId, amount: num(adjustAmount) }], adjustReason),
    onSuccess: async () => {
      setError('')
      setMessage('Payslip adjusted.')
      toast.success('Payslip adjusted')
      setAdjustingPayslipId(null)
      setAdjustHeadId('')
      setAdjustAmount('')
      setAdjustReason('')
      await refresh(selectedRunId)
    },
    onError: (err) => setError(reportApiError(err, 'Could not adjust payslip')),
  })

  const runs = runsQuery.data ?? []
  const runDetail = runDetailQuery.data

  return (
    <div className="space-y-4">
      <div className={panelCls}>
        <h2 className="text-lg font-semibold">Process payroll</h2>
        <div className="mt-3 flex flex-wrap items-end gap-2">
          <label className="text-sm">
            Pay period
            <input className={`ml-2 ${inputCls}`} value={payPeriod} onChange={(event) => setPayPeriod(event.target.value)} placeholder="2026-12" />
          </label>
          <button type="button" className={primaryCls} disabled={processMutation.isPending} onClick={() => processMutation.mutate()}>
            {processMutation.isPending ? 'Processing…' : 'Process draft'}
          </button>
          <label className="text-sm">
            Bank ledger
            <select className={`ml-2 ${inputCls}`} value={bankLedgerId} onChange={(event) => setBankLedgerId(event.target.value)}>
              <option value="">{ledgersQuery.isLoading ? 'Loading ledgers…' : 'Select bank ledger'}</option>
              {(ledgersQuery.data ?? []).map((option) => (
                <option key={option.value} value={option.value}>
                  {option.label}
                </option>
              ))}
            </select>
          </label>
          <label className="text-sm">
            Void reason
            <input className={`ml-2 ${inputCls}`} value={reason} onChange={(event) => setReason(event.target.value)} placeholder="At least 5 characters" />
          </label>
        </div>
        {error && <p className="mt-2 text-sm text-destructive">{error}</p>}
        {message && <p className="mt-2 text-sm text-green-600">{message}</p>}
      </div>

      <div className="overflow-x-auto rounded-xl border border-border bg-card">
        <table className="w-full text-sm">
          <thead>
            <tr className="border-b border-border text-left">
              <th className="p-2">Period</th>
              <th className="p-2">Status</th>
              <th className="p-2">Gross</th>
              <th className="p-2">Deductions</th>
              <th className="p-2">Net</th>
              <th className="p-2">Actions</th>
            </tr>
          </thead>
          <tbody>
            {runs.map((run) => (
              <tr key={run.id} className="border-b border-border/60">
                <td className="p-2">{run.pay_period}</td>
                <td className="p-2">{run.status}</td>
                <td className="p-2">{Number(run.total_gross).toFixed(2)}</td>
                <td className="p-2">{Number(run.total_deductions).toFixed(2)}</td>
                <td className="p-2">{Number(run.total_net_pay).toFixed(2)}</td>
                <td className="flex flex-wrap gap-1 p-2">
                  {run.status === 'DRAFT' && (
                    <button type="button" className={btnCls} onClick={() => actionMutation.mutate({ action: 'approve', runId: run.id })}>
                      Approve
                    </button>
                  )}
                  {run.status === 'APPROVED' && (
                    <button type="button" className={btnCls} onClick={() => actionMutation.mutate({ action: 'finalize', runId: run.id })}>
                      Finalize
                    </button>
                  )}
                  {run.status === 'FINALIZED' && (
                    <button
                      type="button"
                      className={btnCls}
                      disabled={!bankLedgerId}
                      onClick={() => actionMutation.mutate({ action: 'disburse', runId: run.id })}
                    >
                      Disburse
                    </button>
                  )}
                  {run.status !== 'VOIDED' && (
                    <button type="button" className={dangerCls} onClick={() => actionMutation.mutate({ action: 'void', runId: run.id })}>
                      Void
                    </button>
                  )}
                  <button type="button" className={btnCls} onClick={() => setSelectedRunId(run.id)}>
                    View
                  </button>
                  <button type="button" className={btnCls} onClick={() => setSelectedPeriod(run.pay_period)}>
                    Audit
                  </button>
                  {neft && neft.runId === run.id && (
                    <button type="button" className={btnCls} onClick={() => downloadCsv(`neft-${run.pay_period}.csv`, neft.csv)}>
                      NEFT CSV
                    </button>
                  )}
                </td>
              </tr>
            ))}
            {runs.length === 0 && (
              <tr>
                <td className="p-2 text-muted-foreground" colSpan={6}>
                  No payroll runs yet.
                </td>
              </tr>
            )}
          </tbody>
        </table>
      </div>

      {selectedRunId && (
        <div className={panelCls}>
          <h3 className="font-semibold">Run details {runDetail ? `· ${runDetail.pay_period} (${runDetail.status})` : ''}</h3>
          {runDetailQuery.isLoading && <p className="mt-2 text-sm">Loading payslips…</p>}
          {runDetail?.payslips && runDetail.payslips.length > 0 ? (
            <div className="mt-3 space-y-3">
              {runDetail.payslips.map((payslip) => (
                <div key={payslip.id} className="rounded border border-border p-3 text-sm">
                  <div className="flex flex-wrap items-center justify-between gap-2">
                    <div>
                      <span className="font-medium">{employeeName(payslip.employee)}</span>
                      <span className="ml-2 text-xs text-muted-foreground">{payslip.employee?.employee_code}</span>
                      <span className="ml-2 text-xs text-muted-foreground">
                        Paid days {Number(payslip.paid_days)} · LOP {Number(payslip.lop_days)} · {payslip.payment_status}
                      </span>
                    </div>
                    <div className="text-xs">
                      Gross {Number(payslip.gross_earnings).toFixed(2)} · Deductions {Number(payslip.total_deductions).toFixed(2)} · Net{' '}
                      <strong>{Number(payslip.net_pay).toFixed(2)}</strong>
                    </div>
                    <button
                      type="button"
                      className={btnCls}
                      onClick={() => {
                        setAdjustingPayslipId(adjustingPayslipId === payslip.id ? null : payslip.id)
                        setAdjustHeadId('')
                        setAdjustAmount('')
                        setAdjustReason('')
                      }}
                    >
                      Adjust
                    </button>
                  </div>
                  <div className="mt-2 flex flex-wrap gap-2">
                    {(payslip.items ?? []).map((item) => (
                      <span key={item.id} className="rounded bg-muted px-2 py-0.5 text-xs">
                        {(item.payHead?.code ?? item.payHead?.name ?? 'Item') + ': ' + Number(item.computed_amount).toFixed(2)}
                      </span>
                    ))}
                  </div>
                  {adjustingPayslipId === payslip.id && (
                    <div className="mt-2 flex flex-wrap items-end gap-2">
                      <select className={inputCls} value={adjustHeadId} onChange={(event) => setAdjustHeadId(event.target.value)}>
                        <option value="">Select pay head</option>
                        {(payHeadsQuery.data ?? []).map((head) => (
                          <option key={head.id} value={head.id}>
                            {head.code} · {head.name}
                          </option>
                        ))}
                      </select>
                      <input className={inputCls} type="number" min="0" step="0.01" placeholder="Amount" value={adjustAmount} onChange={(event) => setAdjustAmount(event.target.value)} />
                      <input className={inputCls} placeholder="Reason (min 5 characters)" value={adjustReason} onChange={(event) => setAdjustReason(event.target.value)} />
                      <button
                        type="button"
                        className={primaryCls}
                        disabled={!adjustHeadId || adjustAmount === '' || adjustReason.trim().length < 5 || adjustMutation.isPending}
                        onClick={() => adjustMutation.mutate(payslip.id)}
                      >
                        Save adjustment
                      </button>
                    </div>
                  )}
                </div>
              ))}
            </div>
          ) : (
            !runDetailQuery.isLoading && <p className="mt-2 text-sm text-muted-foreground">No payslips in this run.</p>
          )}
        </div>
      )}

      <div className={panelCls}>
        <h3 className="font-semibold">History &amp; Audit Log {selectedPeriod ? `· ${selectedPeriod}` : ''}</h3>
        <div className="mt-2 space-y-2">
          {(auditQuery.data ?? []).map((log) => (
            <div key={log.id} className="rounded border border-border p-2 text-xs">
              <div className="font-medium">
                {log.performed_at} · {log.action} · {log.entity_type}
              </div>
              <div className="text-muted-foreground">By {log.performed_by}</div>
              {log.reason && <div>Reason: {log.reason}</div>}
              {log.old_values && <pre className="mt-1 overflow-x-auto whitespace-pre-wrap text-[11px]">Before: {log.old_values}</pre>}
              {log.new_values && <pre className="overflow-x-auto whitespace-pre-wrap text-[11px]">After: {log.new_values}</pre>}
            </div>
          ))}
          {(auditQuery.data ?? []).length === 0 && <p className="text-xs text-muted-foreground">No audit entries.</p>}
        </div>
      </div>
    </div>
  )
}

function MastersPanel() {
  const [tab, setTab] = useState<'employees' | 'pay-heads' | 'attendance' | 'structures' | 'loans' | 'slabs' | 'org'>('employees')
  const tabs: Array<{ key: typeof tab; label: string }> = [
    { key: 'employees', label: 'Employees' },
    { key: 'pay-heads', label: 'Pay heads' },
    { key: 'attendance', label: 'Attendance' },
    { key: 'structures', label: 'Salary structures' },
    { key: 'loans', label: 'Loans' },
    { key: 'slabs', label: 'Statutory slabs' },
    { key: 'org', label: 'Departments & types' },
  ]

  return (
    <div className="space-y-3">
      <div className="flex flex-wrap gap-1">
        {tabs.map((entry) => (
          <button key={entry.key} type="button" className={tab === entry.key ? primaryCls : btnCls} onClick={() => setTab(entry.key)}>
            {entry.label}
          </button>
        ))}
      </div>
      {tab === 'employees' && <EmployeesPanel />}
      {tab === 'pay-heads' && <PayHeadsPanel />}
      {tab === 'attendance' && <AttendancePanel />}
      {tab === 'structures' && <StructuresPanel />}
      {tab === 'loans' && <LoansPanel />}
      {tab === 'slabs' && <SlabsPanel />}
      {tab === 'org' && <OrgPanel />}
    </div>
  )
}

function EmployeesPanel() {
  const queryClient = useQueryClient()
  const employees = useQuery(payrollEmployeesQueryOptions())
  const [form, setForm] = useState({
    employeeCode: '',
    firstName: '',
    lastName: '',
    pan: '',
    workState: '',
    bankAccountNo: '',
    ifscCode: '',
    taxRegime: 'NEW',
    isPfApplicable: true,
    isEsiApplicable: true,
    isPtApplicable: true,
  })
  const [error, setError] = useState('')
  const refresh = () => queryClient.invalidateQueries({ queryKey: ['operations', 'payroll'] })

  const createMutation = useMutation({
    mutationFn: () => operationsApi.payroll.createEmployee({ ...form }),
    onSuccess: () => {
      setError('')
      setForm({ ...form, employeeCode: '', firstName: '', lastName: '', pan: '', bankAccountNo: '', ifscCode: '' })
      refresh()
    },
    onError: (err) => setError(reportApiError(err, 'Could not create employee')),
  })
  const deleteMutation = useMutation({
    mutationFn: (id: string) => operationsApi.payroll.deleteEmployee(id),
    onSuccess: refresh,
    onError: (err) => setError(reportApiError(err, 'Could not delete employee')),
  })

  return (
    <div className={panelCls}>
      <h3 className="font-semibold">Employees</h3>
      {error && <p className="mt-2 text-sm text-destructive">{error}</p>}
      <div className="mt-3 flex flex-wrap items-end gap-2">
        <input className={inputCls} placeholder="Employee code" value={form.employeeCode} onChange={(event) => setForm({ ...form, employeeCode: event.target.value })} />
        <input className={inputCls} placeholder="First name" value={form.firstName} onChange={(event) => setForm({ ...form, firstName: event.target.value })} />
        <input className={inputCls} placeholder="Last name" value={form.lastName} onChange={(event) => setForm({ ...form, lastName: event.target.value })} />
        <input className={inputCls} placeholder="PAN" value={form.pan} onChange={(event) => setForm({ ...form, pan: event.target.value })} />
        <input className={inputCls} placeholder="Work state" value={form.workState} onChange={(event) => setForm({ ...form, workState: event.target.value })} />
        <input className={inputCls} placeholder="Bank account no" value={form.bankAccountNo} onChange={(event) => setForm({ ...form, bankAccountNo: event.target.value })} />
        <input className={inputCls} placeholder="IFSC" value={form.ifscCode} onChange={(event) => setForm({ ...form, ifscCode: event.target.value })} />
        <select className={inputCls} value={form.taxRegime} onChange={(event) => setForm({ ...form, taxRegime: event.target.value })}>
          <option value="NEW">New tax regime</option>
          <option value="OLD">Old tax regime</option>
        </select>
        <label className="text-sm">
          <input type="checkbox" className="mr-1" checked={form.isPfApplicable} onChange={(event) => setForm({ ...form, isPfApplicable: event.target.checked })} />
          PF
        </label>
        <label className="text-sm">
          <input type="checkbox" className="mr-1" checked={form.isEsiApplicable} onChange={(event) => setForm({ ...form, isEsiApplicable: event.target.checked })} />
          ESI
        </label>
        <label className="text-sm">
          <input type="checkbox" className="mr-1" checked={form.isPtApplicable} onChange={(event) => setForm({ ...form, isPtApplicable: event.target.checked })} />
          PT
        </label>
        <button type="button" className={primaryCls} disabled={!form.employeeCode || !form.firstName || createMutation.isPending} onClick={() => createMutation.mutate()}>
          Add employee
        </button>
      </div>
      <SimpleTable
        headers={['Code', 'Name', 'PAN', 'State', 'Bank', 'Regime', 'Status', '']}
        rows={(employees.data ?? []).map((employee) => [
          employee.employee_code,
          employeeName(employee),
          employee.pan ?? '—',
          employee.work_state ?? '—',
          employee.bank_account_no ?? '—',
          employee.tax_regime ?? '—',
          employee.status ?? '—',
          <button key="delete" type="button" className={dangerCls} onClick={() => deleteMutation.mutate(employee.id)}>
            Delete
          </button>,
        ])}
      />
    </div>
  )
}

function PayHeadsPanel() {
  const queryClient = useQueryClient()
  const payHeads = useQuery(payrollPayHeadsQueryOptions())
  const [form, setForm] = useState({
    name: '',
    code: '',
    payHeadType: 'EARNING',
    calculationType: 'FLAT_RATE',
    formulaExpression: '',
    sortOrder: '0',
    isPfWage: false,
    isEsiWage: false,
    isPtWage: false,
    isTaxable: true,
  })
  const [error, setError] = useState('')
  const refresh = () => queryClient.invalidateQueries({ queryKey: ['operations', 'payroll'] })

  const createMutation = useMutation({
    mutationFn: () =>
      operationsApi.payroll.createPayHead({
        ...form,
        sortOrder: num(form.sortOrder),
        formulaExpression: form.formulaExpression.trim() === '' ? null : form.formulaExpression,
      }),
    onSuccess: () => {
      setError('')
      setForm({ ...form, name: '', code: '', formulaExpression: '' })
      refresh()
    },
    onError: (err) => setError(reportApiError(err, 'Could not create pay head')),
  })
  const deleteMutation = useMutation({
    mutationFn: (id: string) => operationsApi.payroll.deletePayHead(id),
    onSuccess: refresh,
    onError: (err) => setError(reportApiError(err, 'Could not delete pay head')),
  })

  return (
    <div className={panelCls}>
      <h3 className="font-semibold">Pay heads</h3>
      {error && <p className="mt-2 text-sm text-destructive">{error}</p>}
      <div className="mt-3 flex flex-wrap items-end gap-2">
        <input className={inputCls} placeholder="Name" value={form.name} onChange={(event) => setForm({ ...form, name: event.target.value })} />
        <input className={inputCls} placeholder="Code" value={form.code} onChange={(event) => setForm({ ...form, code: event.target.value })} />
        <select className={inputCls} value={form.payHeadType} onChange={(event) => setForm({ ...form, payHeadType: event.target.value })}>
          {['EARNING', 'DEDUCTION', 'EMPLOYER_CONTRIBUTION', 'REIMBURSEMENT'].map((type) => (
            <option key={type} value={type}>
              {type}
            </option>
          ))}
        </select>
        <select className={inputCls} value={form.calculationType} onChange={(event) => setForm({ ...form, calculationType: event.target.value })}>
          {['FLAT_RATE', 'AS_COMPUTED_VALUE', 'ON_ATTENDANCE', 'ON_PRODUCTION', 'USER_DEFINED', 'ON_OVERTIME'].map((type) => (
            <option key={type} value={type}>
              {type}
            </option>
          ))}
        </select>
        <input className={inputCls} placeholder="Formula (e.g. BASIC * 0.4)" value={form.formulaExpression} onChange={(event) => setForm({ ...form, formulaExpression: event.target.value })} />
        <input className={`${inputCls} w-20`} type="number" min="0" placeholder="Order" value={form.sortOrder} onChange={(event) => setForm({ ...form, sortOrder: event.target.value })} />
        <label className="text-sm">
          <input type="checkbox" className="mr-1" checked={form.isPfWage} onChange={(event) => setForm({ ...form, isPfWage: event.target.checked })} />
          PF wage
        </label>
        <label className="text-sm">
          <input type="checkbox" className="mr-1" checked={form.isEsiWage} onChange={(event) => setForm({ ...form, isEsiWage: event.target.checked })} />
          ESI wage
        </label>
        <label className="text-sm">
          <input type="checkbox" className="mr-1" checked={form.isPtWage} onChange={(event) => setForm({ ...form, isPtWage: event.target.checked })} />
          PT wage
        </label>
        <label className="text-sm">
          <input type="checkbox" className="mr-1" checked={form.isTaxable} onChange={(event) => setForm({ ...form, isTaxable: event.target.checked })} />
          Taxable
        </label>
        <button type="button" className={primaryCls} disabled={!form.name || !form.code || createMutation.isPending} onClick={() => createMutation.mutate()}>
          Add pay head
        </button>
      </div>
      <SimpleTable
        headers={['Code', 'Name', 'Type', 'Calculation', 'Formula', 'Active', '']}
        rows={(payHeads.data ?? []).map((head) => [
          head.code,
          head.name,
          head.pay_head_type,
          head.calculation_type,
          head.formula_expression ?? '—',
          head.is_active === false || head.is_active === 0 ? 'No' : 'Yes',
          <button key="delete" type="button" className={dangerCls} onClick={() => deleteMutation.mutate(head.id)}>
            Delete
          </button>,
        ])}
      />
    </div>
  )
}

function AttendancePanel() {
  const queryClient = useQueryClient()
  const [period, setPeriod] = useState(new Date().toISOString().slice(0, 7))
  const [form, setForm] = useState({ employeeId: '', calendarDays: '30', paidDays: '30', lopDays: '0', overtimeHours: '0', reason: '' })
  const [error, setError] = useState('')
  const employees = useQuery(payrollEmployeesQueryOptions())
  const summaries = useQuery(payrollAttendanceQueryOptions(period))
  const employeeMap = new Map((employees.data ?? []).map((employee) => [employee.id, employee]))

  const mutation = useMutation({
    mutationFn: () =>
      operationsApi.payroll.updateAttendance({
        employeeId: form.employeeId,
        payPeriod: period,
        calendarDays: num(form.calendarDays),
        paidDays: num(form.paidDays),
        lopDays: num(form.lopDays),
        overtimeHours: num(form.overtimeHours),
        ...(form.reason.trim() ? { reason: form.reason } : {}),
      }),
    onSuccess: () => {
      setError('')
      setForm({ ...form, reason: '' })
      queryClient.invalidateQueries({ queryKey: ['operations', 'payroll'] })
    },
    onError: (err) => setError(reportApiError(err, 'Could not update attendance')),
  })

  return (
    <div className={panelCls}>
      <h3 className="font-semibold">Monthly attendance</h3>
      {error && <p className="mt-2 text-sm text-destructive">{error}</p>}
      <div className="mt-3 flex flex-wrap items-end gap-2">
        <label className="text-sm">
          Pay period
          <input className={`ml-2 ${inputCls}`} value={period} onChange={(event) => setPeriod(event.target.value)} placeholder="2026-12" />
        </label>
        <select className={inputCls} value={form.employeeId} onChange={(event) => setForm({ ...form, employeeId: event.target.value })}>
          <option value="">Select employee</option>
          {(employees.data ?? []).map((employee) => (
            <option key={employee.id} value={employee.id}>
              {employee.employee_code} · {employeeName(employee)}
            </option>
          ))}
        </select>
        <input className={`${inputCls} w-24`} type="number" min="0" placeholder="Calendar" value={form.calendarDays} onChange={(event) => setForm({ ...form, calendarDays: event.target.value })} />
        <input className={`${inputCls} w-24`} type="number" min="0" placeholder="Paid days" value={form.paidDays} onChange={(event) => setForm({ ...form, paidDays: event.target.value })} />
        <input className={`${inputCls} w-24`} type="number" min="0" placeholder="LOP days" value={form.lopDays} onChange={(event) => setForm({ ...form, lopDays: event.target.value })} />
        <input className={`${inputCls} w-24`} type="number" min="0" placeholder="OT hours" value={form.overtimeHours} onChange={(event) => setForm({ ...form, overtimeHours: event.target.value })} />
        <input className={inputCls} placeholder="Reason (required if locked)" value={form.reason} onChange={(event) => setForm({ ...form, reason: event.target.value })} />
        <button type="button" className={primaryCls} disabled={!form.employeeId || !period || mutation.isPending} onClick={() => mutation.mutate()}>
          Save attendance
        </button>
      </div>
      <SimpleTable
        headers={['Employee', 'Period', 'Calendar', 'Paid', 'LOP', 'OT hours', 'Locked', '']}
        rows={(summaries.data ?? []).map((summary) => {
          const employee = employeeMap.get(summary.employee_id)
          return [
            employee ? `${employee.employee_code} · ${employeeName(employee)}` : summary.employee_id,
            summary.pay_period,
            Number(summary.calendar_days),
            Number(summary.paid_days),
            Number(summary.lop_days),
            Number(summary.overtime_hours),
            summary.is_locked ? 'Yes' : 'No',
            <button
              key="edit"
              type="button"
              className={btnCls}
              onClick={() =>
                setForm({
                  employeeId: summary.employee_id,
                  calendarDays: String(Number(summary.calendar_days)),
                  paidDays: String(Number(summary.paid_days)),
                  lopDays: String(Number(summary.lop_days)),
                  overtimeHours: String(Number(summary.overtime_hours)),
                  reason: '',
                })
              }
            >
              Edit
            </button>,
          ]
        })}
      />
    </div>
  )
}

type StructureItemRow = { key: number; payHeadId: string; amount: string }
let structureItemKey = 0

function StructuresPanel() {
  const queryClient = useQueryClient()
  const [employeeId, setEmployeeId] = useState('')
  const [effectiveFrom, setEffectiveFrom] = useState(new Date().toISOString().slice(0, 10))
  const [ctcMonthly, setCtcMonthly] = useState('')
  const [reason, setReason] = useState('')
  const [items, setItems] = useState<StructureItemRow[]>([{ key: ++structureItemKey, payHeadId: '', amount: '' }])
  const [error, setError] = useState('')
  const employees = useQuery(payrollEmployeesQueryOptions())
  const payHeads = useQuery(payrollPayHeadsQueryOptions())
  const structures = useQuery(payrollSalaryStructuresQueryOptions(employeeId || undefined))

  const mutation = useMutation({
    mutationFn: () =>
      operationsApi.payroll.createSalaryStructure(employeeId, {
        effectiveFrom,
        ctcMonthly: num(ctcMonthly),
        reason,
        items: items.filter((item) => item.payHeadId && item.amount !== '').map((item) => ({ payHeadId: item.payHeadId, amountOrRate: num(item.amount) })),
      }),
    onSuccess: () => {
      setError('')
      setReason('')
      setItems([{ key: ++structureItemKey, payHeadId: '', amount: '' }])
      queryClient.invalidateQueries({ queryKey: ['operations', 'payroll'] })
    },
    onError: (err) => setError(reportApiError(err, 'Could not save salary structure')),
  })

  return (
    <div className={panelCls}>
      <h3 className="font-semibold">Salary structures</h3>
      {error && <p className="mt-2 text-sm text-destructive">{error}</p>}
      <div className="mt-3 flex flex-wrap items-end gap-2">
        <select className={inputCls} value={employeeId} onChange={(event) => setEmployeeId(event.target.value)}>
          <option value="">All employees</option>
          {(employees.data ?? []).map((employee) => (
            <option key={employee.id} value={employee.id}>
              {employee.employee_code} · {employeeName(employee)}
            </option>
          ))}
        </select>
        <input className={inputCls} type="date" value={effectiveFrom} onChange={(event) => setEffectiveFrom(event.target.value)} />
        <input className={`${inputCls} w-32`} type="number" min="0" placeholder="CTC monthly" value={ctcMonthly} onChange={(event) => setCtcMonthly(event.target.value)} />
        <input className={inputCls} placeholder="Reason (min 5 characters)" value={reason} onChange={(event) => setReason(event.target.value)} />
      </div>
      <div className="mt-2 space-y-1">
        {items.map((item) => (
          <div key={item.key} className="flex flex-wrap items-center gap-2">
            <select
              className={inputCls}
              value={item.payHeadId}
              onChange={(event) => setItems(items.map((row) => (row.key === item.key ? { ...row, payHeadId: event.target.value } : row)))}
            >
              <option value="">Select pay head</option>
              {(payHeads.data ?? [])
                .filter((head) => head.pay_head_type === 'EARNING' || head.pay_head_type === 'DEDUCTION')
                .map((head) => (
                  <option key={head.id} value={head.id}>
                    {head.code} · {head.name}
                  </option>
                ))}
            </select>
            <input
              className={`${inputCls} w-28`}
              type="number"
              min="0"
              placeholder="Amount / rate"
              value={item.amount}
              onChange={(event) => setItems(items.map((row) => (row.key === item.key ? { ...row, amount: event.target.value } : row)))}
            />
            <button type="button" className={dangerCls} onClick={() => setItems(items.filter((row) => row.key !== item.key))}>
              Remove
            </button>
          </div>
        ))}
        <div className="flex gap-2">
          <button type="button" className={btnCls} onClick={() => setItems([...items, { key: ++structureItemKey, payHeadId: '', amount: '' }])}>
            + Add item
          </button>
          <button
            type="button"
            className={primaryCls}
            disabled={!employeeId || reason.trim().length < 5 || items.every((item) => !item.payHeadId) || mutation.isPending}
            onClick={() => mutation.mutate()}
          >
            Save structure
          </button>
        </div>
      </div>
      <SimpleTable
        headers={['Employee', 'Effective from', 'CTC monthly', 'Items', 'Remarks']}
        rows={(structures.data ?? []).map((structure) => [
          employeeName(structure.employee),
          structure.effective_from,
          Number(structure.ctc_monthly).toFixed(2),
          (structure.items ?? []).map((item) => `${item.payHead?.code ?? item.pay_head_id}: ${Number(item.amount_or_rate)}`).join(', ') || '—',
          structure.remarks ?? '—',
        ])}
      />
    </div>
  )
}

function LoansPanel() {
  const queryClient = useQueryClient()
  const [form, setForm] = useState({ employeeId: '', principalAmount: '', emiAmount: '', startPeriod: new Date().toISOString().slice(0, 7) })
  const [error, setError] = useState('')
  const employees = useQuery(payrollEmployeesQueryOptions())
  const loans = useQuery(payrollLoansQueryOptions())
  const employeeMap = new Map((employees.data ?? []).map((employee) => [employee.id, employee]))
  const refresh = () => queryClient.invalidateQueries({ queryKey: ['operations', 'payroll'] })

  const createMutation = useMutation({
    mutationFn: () =>
      operationsApi.payroll.createLoan({
        employeeId: form.employeeId,
        principalAmount: num(form.principalAmount),
        emiAmount: num(form.emiAmount),
        startPeriod: form.startPeriod,
      }),
    onSuccess: () => {
      setError('')
      setForm({ ...form, principalAmount: '', emiAmount: '' })
      refresh()
    },
    onError: (err) => setError(reportApiError(err, 'Could not create loan')),
  })
  const updateMutation = useMutation({
    mutationFn: ({ id, status }: { id: string; status: string }) => operationsApi.payroll.updateLoan(id, { status }),
    onSuccess: refresh,
    onError: (err) => setError(reportApiError(err, 'Could not update loan')),
  })
  const deleteMutation = useMutation({
    mutationFn: (id: string) => operationsApi.payroll.deleteLoan(id),
    onSuccess: refresh,
    onError: (err) => setError(reportApiError(err, 'Could not delete loan')),
  })

  return (
    <div className={panelCls}>
      <h3 className="font-semibold">Employee loans</h3>
      {error && <p className="mt-2 text-sm text-destructive">{error}</p>}
      <div className="mt-3 flex flex-wrap items-end gap-2">
        <select className={inputCls} value={form.employeeId} onChange={(event) => setForm({ ...form, employeeId: event.target.value })}>
          <option value="">Select employee</option>
          {(employees.data ?? []).map((employee) => (
            <option key={employee.id} value={employee.id}>
              {employee.employee_code} · {employeeName(employee)}
            </option>
          ))}
        </select>
        <input className={`${inputCls} w-32`} type="number" min="0" placeholder="Principal" value={form.principalAmount} onChange={(event) => setForm({ ...form, principalAmount: event.target.value })} />
        <input className={`${inputCls} w-28`} type="number" min="0" placeholder="EMI" value={form.emiAmount} onChange={(event) => setForm({ ...form, emiAmount: event.target.value })} />
        <input className={`${inputCls} w-28`} placeholder="2026-01" value={form.startPeriod} onChange={(event) => setForm({ ...form, startPeriod: event.target.value })} />
        <button
          type="button"
          className={primaryCls}
          disabled={!form.employeeId || form.principalAmount === '' || createMutation.isPending}
          onClick={() => createMutation.mutate()}
        >
          Add loan
        </button>
      </div>
      <SimpleTable
        headers={['Employee', 'Principal', 'Balance', 'EMI', 'Start', 'Status', '']}
        rows={(loans.data ?? []).map((loan) => [
          employeeName(employeeMap.get(loan.employee_id)),
          Number(loan.principal_amount).toFixed(2),
          Number(loan.balance_amount).toFixed(2),
          Number(loan.emi_amount).toFixed(2),
          loan.start_period,
          loan.status ?? '—',
          <span key="actions" className="flex gap-1">
            <button
              type="button"
              className={btnCls}
              onClick={() => updateMutation.mutate({ id: loan.id, status: loan.status === 'CLOSED' ? 'ACTIVE' : 'CLOSED' })}
            >
              {loan.status === 'CLOSED' ? 'Reopen' : 'Close'}
            </button>
            <button type="button" className={dangerCls} onClick={() => deleteMutation.mutate(loan.id)}>
              Delete
            </button>
          </span>,
        ])}
      />
    </div>
  )
}

function SlabsPanel() {
  const queryClient = useQueryClient()
  const slabs = useQuery(payrollSlabsQueryOptions())
  const [form, setForm] = useState({
    taxType: 'INCOME_TAX_NEW',
    stateName: '',
    effectiveFrom: new Date().toISOString().slice(0, 10),
    minAmount: '0',
    maxAmount: '',
    taxRatePercent: '0',
    flatTaxAmount: '0',
    wageCeiling: '',
  })
  const [error, setError] = useState('')
  const refresh = () => queryClient.invalidateQueries({ queryKey: ['operations', 'payroll'] })

  const createMutation = useMutation({
    mutationFn: () =>
      operationsApi.payroll.createStatutorySlab({
        taxType: form.taxType,
        stateName: form.stateName.trim() === '' ? null : form.stateName,
        effectiveFrom: form.effectiveFrom,
        minAmount: num(form.minAmount),
        maxAmount: form.maxAmount === '' ? null : num(form.maxAmount),
        taxRatePercent: num(form.taxRatePercent),
        flatTaxAmount: num(form.flatTaxAmount),
        wageCeiling: form.wageCeiling === '' ? null : num(form.wageCeiling),
      }),
    onSuccess: () => {
      setError('')
      refresh()
    },
    onError: (err) => setError(reportApiError(err, 'Could not create statutory slab')),
  })
  const deleteMutation = useMutation({
    mutationFn: (id: string) => operationsApi.payroll.deleteStatutorySlab(id),
    onSuccess: refresh,
    onError: (err) => setError(reportApiError(err, 'Could not delete statutory slab')),
  })

  return (
    <div className={panelCls}>
      <h3 className="font-semibold">Statutory slabs</h3>
      <p className="mt-1 text-xs text-muted-foreground">
        Use INCOME_TAX_NEW or INCOME_TAX_OLD for annual income tax slabs (amounts are annual). PF, ESI and PROFESSIONAL_TAX use monthly amounts.
      </p>
      {error && <p className="mt-2 text-sm text-destructive">{error}</p>}
      <div className="mt-3 flex flex-wrap items-end gap-2">
        <select className={inputCls} value={form.taxType} onChange={(event) => setForm({ ...form, taxType: event.target.value })}>
          {['INCOME_TAX_NEW', 'INCOME_TAX_OLD', 'PROFESSIONAL_TAX', 'PF', 'ESI'].map((type) => (
            <option key={type} value={type}>
              {type}
            </option>
          ))}
        </select>
        <input className={inputCls} placeholder="State (PT only)" value={form.stateName} onChange={(event) => setForm({ ...form, stateName: event.target.value })} />
        <input className={inputCls} type="date" value={form.effectiveFrom} onChange={(event) => setForm({ ...form, effectiveFrom: event.target.value })} />
        <input className={`${inputCls} w-24`} type="number" min="0" placeholder="Min" value={form.minAmount} onChange={(event) => setForm({ ...form, minAmount: event.target.value })} />
        <input className={`${inputCls} w-24`} type="number" min="0" placeholder="Max" value={form.maxAmount} onChange={(event) => setForm({ ...form, maxAmount: event.target.value })} />
        <input className={`${inputCls} w-20`} type="number" min="0" placeholder="Rate %" value={form.taxRatePercent} onChange={(event) => setForm({ ...form, taxRatePercent: event.target.value })} />
        <input className={`${inputCls} w-24`} type="number" min="0" placeholder="Flat" value={form.flatTaxAmount} onChange={(event) => setForm({ ...form, flatTaxAmount: event.target.value })} />
        <input className={`${inputCls} w-28`} type="number" min="0" placeholder="Wage ceiling" value={form.wageCeiling} onChange={(event) => setForm({ ...form, wageCeiling: event.target.value })} />
        <button type="button" className={primaryCls} disabled={createMutation.isPending} onClick={() => createMutation.mutate()}>
          Add slab
        </button>
      </div>
      <SimpleTable
        headers={['Type', 'State / regime', 'Effective', 'Min', 'Max', 'Rate %', 'Flat', 'Ceiling', '']}
        rows={(slabs.data ?? []).map((slab) => [
          slab.tax_type,
          slab.state_name ?? '—',
          slab.effective_from,
          Number(slab.min_amount),
          slab.max_amount == null ? '—' : Number(slab.max_amount),
          Number(slab.tax_rate_percent),
          Number(slab.flat_tax_amount),
          slab.wage_ceiling == null ? '—' : Number(slab.wage_ceiling),
          <button key="delete" type="button" className={dangerCls} onClick={() => deleteMutation.mutate(slab.id)}>
            Delete
          </button>,
        ])}
      />
    </div>
  )
}

function OrgPanel() {
  const queryClient = useQueryClient()
  const departments = useQuery(payrollDepartmentsQueryOptions())
  const designations = useQuery(payrollDesignationsQueryOptions())
  const attendanceTypes = useQuery(payrollAttendanceTypesQueryOptions())
  const [departmentName, setDepartmentName] = useState('')
  const [designationName, setDesignationName] = useState('')
  const [typeForm, setTypeForm] = useState({ name: '', code: '', attendanceCategory: 'PRESENT', unit: 'DAYS', payMultiplier: '1' })
  const [error, setError] = useState('')
  const refresh = () => queryClient.invalidateQueries({ queryKey: ['operations', 'payroll'] })

  const departmentMutation = useMutation({
    mutationFn: async (action: { create?: string; remove?: string }) => {
      if (action.remove) {
        await operationsApi.payroll.deleteDepartment(action.remove)
      } else {
        await operationsApi.payroll.createDepartment({ name: action.create })
      }
    },
    onSuccess: () => {
      setError('')
      setDepartmentName('')
      refresh()
    },
    onError: (err) => setError(reportApiError(err, 'Department action failed')),
  })
  const designationMutation = useMutation({
    mutationFn: async (action: { create?: string; remove?: string }) => {
      if (action.remove) {
        await operationsApi.payroll.deleteDesignation(action.remove)
      } else {
        await operationsApi.payroll.createDesignation({ name: action.create })
      }
    },
    onSuccess: () => {
      setError('')
      setDesignationName('')
      refresh()
    },
    onError: (err) => setError(reportApiError(err, 'Designation action failed')),
  })
  const attendanceTypeMutation = useMutation({
    mutationFn: async (action: { create?: typeof typeForm; remove?: string }) => {
      if (action.remove) {
        await operationsApi.payroll.deleteAttendanceType(action.remove)
      } else {
        await operationsApi.payroll.createAttendanceType({ ...action.create, payMultiplier: num(action.create?.payMultiplier ?? '1') })
      }
    },
    onSuccess: () => {
      setError('')
      setTypeForm({ ...typeForm, name: '', code: '' })
      refresh()
    },
    onError: (err) => setError(reportApiError(err, 'Attendance type action failed')),
  })

  return (
    <div className="space-y-4">
      {error && <p className="text-sm text-destructive">{error}</p>}
      <div className={panelCls}>
        <h3 className="font-semibold">Departments</h3>
        <div className="mt-2 flex flex-wrap items-center gap-2">
          <input className={inputCls} placeholder="Department name" value={departmentName} onChange={(event) => setDepartmentName(event.target.value)} />
          <button type="button" className={primaryCls} disabled={!departmentName.trim()} onClick={() => departmentMutation.mutate({ create: departmentName })}>
            Add department
          </button>
        </div>
        <SimpleTable
          headers={['Name', '']}
          rows={(departments.data ?? []).map((department) => [
            department.name,
            <button key="delete" type="button" className={dangerCls} onClick={() => departmentMutation.mutate({ remove: department.id })}>
              Delete
            </button>,
          ])}
        />
      </div>
      <div className={panelCls}>
        <h3 className="font-semibold">Designations</h3>
        <div className="mt-2 flex flex-wrap items-center gap-2">
          <input className={inputCls} placeholder="Designation name" value={designationName} onChange={(event) => setDesignationName(event.target.value)} />
          <button type="button" className={primaryCls} disabled={!designationName.trim()} onClick={() => designationMutation.mutate({ create: designationName })}>
            Add designation
          </button>
        </div>
        <SimpleTable
          headers={['Name', '']}
          rows={(designations.data ?? []).map((designation) => [
            designation.name,
            <button key="delete" type="button" className={dangerCls} onClick={() => designationMutation.mutate({ remove: designation.id })}>
              Delete
            </button>,
          ])}
        />
      </div>
      <div className={panelCls}>
        <h3 className="font-semibold">Attendance types</h3>
        <div className="mt-2 flex flex-wrap items-end gap-2">
          <input className={inputCls} placeholder="Name" value={typeForm.name} onChange={(event) => setTypeForm({ ...typeForm, name: event.target.value })} />
          <input className={inputCls} placeholder="Code" value={typeForm.code} onChange={(event) => setTypeForm({ ...typeForm, code: event.target.value })} />
          <select className={inputCls} value={typeForm.attendanceCategory} onChange={(event) => setTypeForm({ ...typeForm, attendanceCategory: event.target.value })}>
            {['PRESENT', 'ABSENT', 'LEAVE', 'HALF_DAY', 'OVERTIME'].map((category) => (
              <option key={category} value={category}>
                {category}
              </option>
            ))}
          </select>
          <select className={inputCls} value={typeForm.unit} onChange={(event) => setTypeForm({ ...typeForm, unit: event.target.value })}>
            {['DAYS', 'HOURS'].map((unit) => (
              <option key={unit} value={unit}>
                {unit}
              </option>
            ))}
          </select>
          <input className={`${inputCls} w-24`} type="number" min="0" step="0.25" placeholder="Multiplier" value={typeForm.payMultiplier} onChange={(event) => setTypeForm({ ...typeForm, payMultiplier: event.target.value })} />
          <button type="button" className={primaryCls} disabled={!typeForm.name || !typeForm.code} onClick={() => attendanceTypeMutation.mutate({ create: typeForm })}>
            Add attendance type
          </button>
        </div>
        <SimpleTable
          headers={['Code', 'Name', 'Category', 'Unit', 'Multiplier', '']}
          rows={(attendanceTypes.data ?? []).map((type) => [
            type.code,
            type.name,
            type.attendance_category ?? '—',
            type.unit ?? '—',
            type.pay_multiplier ?? '—',
            <button key="delete" type="button" className={dangerCls} onClick={() => attendanceTypeMutation.mutate({ remove: type.id })}>
              Delete
            </button>,
          ])}
        />
      </div>
    </div>
  )
}

function SimpleTable({ headers, rows }: { headers: string[]; rows: Array<Array<React.ReactNode>> }) {
  return (
    <div className="mt-3 overflow-x-auto">
      <table className="w-full text-sm">
        <thead>
          <tr className="border-b border-border text-left">
            {headers.map((header, index) => (
              <th key={index} className="p-2">
                {header}
              </th>
            ))}
          </tr>
        </thead>
        <tbody>
          {rows.map((row, rowIndex) => (
            <tr key={rowIndex} className="border-b border-border/60">
              {row.map((cell, cellIndex) => (
                <td key={cellIndex} className="p-2">
                  {cell}
                </td>
              ))}
            </tr>
          ))}
          {rows.length === 0 && (
            <tr>
              <td className="p-2 text-sm text-muted-foreground" colSpan={headers.length}>
                No records.
              </td>
            </tr>
          )}
        </tbody>
      </table>
    </div>
  )
}
