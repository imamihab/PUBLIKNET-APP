<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    /**
     * Menampilkan daftar invoice customer yang sedang login.
     */
    public function index(Request $request): View
    {
        $customer = Auth::guard('customer')->user();

        $status = strtoupper(
            trim(
                (string) $request->query(
                    'status',
                    'ALL'
                )
            )
        );

        $allowedStatuses = [
            'ALL',
            'PAID',
            'UNPAID',
            'PENDING',
            'OVERDUE',
            'FAILED',
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            $status = 'ALL';
        }

        $invoiceQuery = Invoice::query()
            ->with([
                'service',
                'latestPaymentTransaction',
            ])
            ->where(
                'customer_id',
                $customer->id
            )
            ->where(
                'account_id',
                $customer->account_id
            );

        if ($status !== 'ALL') {
            $invoiceQuery->where(
                'status',
                $status
            );
        }

        $invoices = $invoiceQuery
            ->orderByDesc('due_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $summaryQuery = Invoice::query()
            ->where(
                'customer_id',
                $customer->id
            )
            ->where(
                'account_id',
                $customer->account_id
            );

        $totalInvoices =
            (clone $summaryQuery)
                ->count();

        $paidInvoices =
            (clone $summaryQuery)
                ->where(
                    'status',
                    'PAID'
                )
                ->count();

        $unpaidInvoices =
            (clone $summaryQuery)
                ->whereIn(
                    'status',
                    [
                        'UNPAID',
                        'PENDING',
                        'OVERDUE',
                        'FAILED',
                    ]
                )
                ->count();

        $totalOutstanding =
            (clone $summaryQuery)
                ->whereIn(
                    'status',
                    [
                        'UNPAID',
                        'PENDING',
                        'OVERDUE',
                        'FAILED',
                    ]
                )
                ->sum('amount');

        return view(
            'portal.invoices.index',
            compact(
                'customer',
                'invoices',
                'status',
                'totalInvoices',
                'paidInvoices',
                'unpaidInvoices',
                'totalOutstanding'
            )
        );
    }

    /**
     * Menampilkan detail invoice milik customer yang sedang login.
     */
    public function show(Invoice $invoice): View
    {
        $customer = Auth::guard('customer')->user();

        abort_unless(
            (int) $invoice->customer_id
                === (int) $customer->id
            && (int) $invoice->account_id
                === (int) $customer->account_id,
            404
        );

        $invoice->load([
            'service',
            'transactions',
            'paymentTransactions',
            'latestPaymentTransaction',
        ]);

        return view(
            'portal.invoices.show',
            compact(
                'customer',
                'invoice'
            )
        );
    }
}
