<?php

namespace App\Modules\TransactionModules\v1\Integrations\External;

use App\Modules\TransactionModules\v1\Integrations\Contracts\InvoiceIntegrationInterface;
use App\Support\Money;
use Illuminate\Support\Facades\DB;

class InvoiceIntegration implements InvoiceIntegrationInterface
{
    public function find(string $tenantId, string $id): ?array
    {
        $invoice = DB::connection('company')->table('invoices')
            ->where('tenant_id', $tenantId)->where('id', $id)->first();

        if (! $invoice) {
            return null;
        }

        $data = (array) $invoice;
        foreach (['subtotal', 'tax_amount', 'total', 'amount_paid'] as $field) {
            $data[$field] = Money::normalize($data[$field] ?? 0);
        }
        $data['outstanding_amount'] = Money::fromCents(max(0, Money::toCents($data['total']) - Money::toCents($data['amount_paid'])));

        return $data;
    }

    public function outstandingForCustomer(string $tenantId, string $customerId): array
    {
        $rows = DB::connection('company')->table('invoices')
            ->where('tenant_id', $tenantId)
            ->where('customer_id', $customerId)
            ->whereIn('status', ['posted', 'sent', 'overdue'])
            ->orderByDesc('issue_date')
            ->get();

        $items = [];
        $outstandingCents = 0;
        foreach ($rows as $row) {
            $outstanding = max(0, Money::toCents($row->total) - Money::toCents($row->amount_paid));
            $outstandingCents += $outstanding;
            $items[] = array_merge((array) $row, [
                'total' => Money::normalize($row->total),
                'amount_paid' => Money::normalize($row->amount_paid),
                'outstanding_amount' => Money::fromCents($outstanding),
            ]);
        }

        $customer = DB::connection('company')->table('erp_customers')->where('id', $customerId)->first();

        return [
            'customer_id' => $customerId,
            'outstanding_balance' => $customer ? Money::normalize($customer->outstanding_balance) : Money::fromCents($outstandingCents),
            'outstanding_invoices' => $items,
            'latest_invoice' => $items[0] ?? null,
        ];
    }
}
