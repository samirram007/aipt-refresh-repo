<?php

namespace App\Modules\TransactionModules\v1\ERP\Services;

use App\Modules\TransactionModules\v1\Integrations\Events\EventEnvelope;
use App\Modules\TransactionModules\v1\Integrations\Events\OutboxRecorder;
use App\Support\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentService
{
    public function __construct(private OutboxRecorder $outbox) {}

    public function receive(string $tenantId, string $companyId, array $data): array
    {
        $db = DB::connection('company');

        return $db->transaction(function () use ($db, $tenantId, $companyId, $data) {
            $customer = $db->table('erp_customers')
                ->where('tenant_id', $tenantId)->where('company_id', $companyId)
                ->where('id', $data['customer_id'] ?? '')->first();
            if (! $customer) {
                abort(422, 'Customer is not valid for the selected company.');
            }

            $amount = Money::normalize($data['amount'] ?? 0);
            if (Money::toCents($amount) <= 0) {
                abort(422, 'Payment amount must be greater than zero.');
            }

            $id = (string) Str::uuid7();
            $record = [
                'id' => $id,
                'tenant_id' => $tenantId,
                'company_id' => $companyId,
                'customer_id' => $customer->id,
                'invoice_id' => null,
                'payment_number' => $data['payment_number'] ?? 'PAY-'.strtoupper(substr($id, 0, 8)),
                'amount' => $amount,
                'method' => $data['method'] ?? 'bank_transfer',
                'status' => 'received',
                'reference' => $data['reference'] ?? null,
                'received_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $db->table('erp_payments')->insert($record);

            $this->outbox->record(EventEnvelope::make(
                'payment.received', $tenantId, $companyId, 'payment', $id,
                ['payment_id' => $id, 'customer_id' => $customer->id, 'amount' => $amount, 'status' => 'received'],
            ));

            return $record;
        });
    }

    public function allocate(string $tenantId, string $paymentId, string $invoiceId): array
    {
        $db = DB::connection('company');

        return $db->transaction(function () use ($db, $tenantId, $paymentId, $invoiceId) {
            $payment = $db->table('erp_payments')->where('tenant_id', $tenantId)->where('id', $paymentId)->first();
            if (! $payment) {
                abort(404, 'Payment not found.');
            }
            if ($payment->status !== 'received') {
                abort(422, 'Payment is not allocatable.');
            }

            $invoice = $db->table('invoices')
                ->where('tenant_id', $tenantId)->where('id', $invoiceId)->first();
            if (! $invoice) {
                abort(404, 'Invoice not found.');
            }
            if (! in_array($invoice->status, ['posted', 'sent', 'overdue'], true)) {
                abort(422, 'Invoice is not open for payment allocation.');
            }
            if ($invoice->customer_id !== $payment->customer_id) {
                abort(422, 'Payment customer does not match invoice customer.');
            }

            $outstandingCents = Money::toCents($invoice->total) - Money::toCents($invoice->amount_paid);
            $paymentCents = Money::toCents($payment->amount);

            if ($paymentCents > $outstandingCents) {
                abort(422, 'Payment amount exceeds invoice outstanding amount.');
            }

            $newPaid = Money::fromCents(Money::toCents($invoice->amount_paid) + $paymentCents);
            $status = Money::toCents($newPaid) >= Money::toCents($invoice->total) ? 'paid' : $invoice->status;

            $db->table('invoices')->where('id', $invoiceId)->update([
                'amount_paid' => $newPaid,
                'status' => $status,
                'updated_at' => now(),
            ]);

            $db->table('erp_payments')->where('id', $paymentId)->update([
                'invoice_id' => $invoiceId,
                'status' => 'allocated',
                'updated_at' => now(),
            ]);

            $customer = $db->table('erp_customers')->where('id', $payment->customer_id)->first();
            $newBalance = Money::fromCents(max(0, Money::toCents($customer?->outstanding_balance ?? 0) - $paymentCents));
            $db->table('erp_customers')->where('id', $payment->customer_id)->update([
                'outstanding_balance' => $newBalance,
                'updated_at' => now(),
            ]);

            $event = EventEnvelope::make(
                'payment.allocated', $tenantId, $payment->company_id, 'payment', $paymentId,
                [
                    'payment_id' => $paymentId,
                    'invoice_id' => $invoiceId,
                    'customer_id' => $payment->customer_id,
                    'amount' => $payment->amount,
                    'status' => 'allocated',
                ],
            );
            $this->outbox->record($event);

            return [
                'payment' => (array) $db->table('erp_payments')->where('id', $paymentId)->first(),
                'invoice' => (array) $db->table('invoices')->where('id', $invoiceId)->first(),
            ];
        });
    }

    public function reverse(string $tenantId, string $paymentId): array
    {
        $db = DB::connection('company');

        return $db->transaction(function () use ($db, $tenantId, $paymentId) {
            $payment = $db->table('erp_payments')->where('tenant_id', $tenantId)->where('id', $paymentId)->first();
            if (! $payment) {
                abort(404, 'Payment not found.');
            }
            if ($payment->status === 'reversed') {
                return (array) $payment;
            }

            if ($payment->invoice_id) {
                $invoice = $db->table('invoices')->where('id', $payment->invoice_id)->first();
                if ($invoice) {
                    $newPaid = Money::fromCents(max(0, Money::toCents($invoice->amount_paid) - Money::toCents($payment->amount)));
                    $db->table('invoices')->where('id', $invoice->id)->update([
                        'amount_paid' => $newPaid,
                        'status' => 'overdue',
                        'updated_at' => now(),
                    ]);
                }

                $customer = $db->table('erp_customers')->where('id', $payment->customer_id)->first();
                if ($customer) {
                    $db->table('erp_customers')->where('id', $customer->id)->update([
                        'outstanding_balance' => Money::fromCents(Money::toCents($customer->outstanding_balance) + Money::toCents($payment->amount)),
                        'updated_at' => now(),
                    ]);
                }
            }

            $db->table('erp_payments')->where('id', $paymentId)->update([
                'status' => 'reversed',
                'updated_at' => now(),
            ]);

            $this->outbox->record(EventEnvelope::make(
                'payment.reversed', $tenantId, $payment->company_id, 'payment', $paymentId,
                [
                    'payment_id' => $paymentId,
                    'invoice_id' => $payment->invoice_id,
                    'customer_id' => $payment->customer_id,
                    'amount' => $payment->amount,
                    'status' => 'reversed',
                ],
            ));

            return (array) $db->table('erp_payments')->where('id', $paymentId)->first();
        });
    }
}
