<?php

namespace App\Http\Controllers;

use App\Models\BillingSetting;
use App\Models\CompanySetting;
use App\Models\CustomerService;
use App\Models\Invoice;
use App\Models\Transaction;
use App\Services\SuspendService;
use App\Services\WhatsAppSenderService;
use App\Services\WhatsAppTemplateService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BillingInvoiceController extends Controller
{
    /**
     * Daftar invoice dan service sesuai tenant login.
     */
    public function index()
    {
        $invoiceQuery = Invoice::with([
            'customer',
            'service',
        ]);

        $this->applyTenantFilter($invoiceQuery);

        $invoices = $invoiceQuery
            ->orderByDesc('id')
            ->get();

        $serviceQuery = CustomerService::with('customer')
            ->where('member_status', 'ACTIVE');

        $this->applyTenantFilter($serviceQuery);

        $services = $serviceQuery
            ->orderByDesc('id')
            ->get();

        return view(
            'billing.invoice.index',
            compact(
                'invoices',
                'services'
            )
        );
    }

    /**
     * Membuat invoice secara manual.
     */
    /**
 * Membuat invoice secara manual.
 */
    public function manualGenerate(
        Request $request,
        WhatsAppSenderService $whatsAppSender
    ) {
        $validated = $request->validate([
            'service_id' => ['required', 'integer'],
            'duration' => ['required', 'integer', 'min:1', 'max:24'],
        ]);

        $service = $this->findServiceForCurrentUser(
            $validated['service_id']
        );

        $duration = (int) $validated['duration'];
        $accountId = (int) $service->account_id;

        if (!$service->activation_date) {
            return back()->with(
                'error',
                'Tanggal aktivasi service belum tersedia.'
            );
        }

        $lastInvoice = Invoice::query()
            ->where('account_id', $accountId)
            ->where('service_id', $service->id)
            ->whereNotNull('coverage_end')
            ->orderByDesc('coverage_end')
            ->first();

        $startDate = $lastInvoice?->coverage_end
            ? Carbon::parse($lastInvoice->coverage_end)->addDay()
            : Carbon::parse($service->activation_date);

        $endDate = $startDate->copy()
            ->addMonthsNoOverflow($duration)
            ->subDay();

        $dueDate = $startDate->copy()
            ->addMonthsNoOverflow($duration);

        $period = $duration === 1
            ? $dueDate->format('F Y')
            : $startDate->format('d M Y')
                . ' - '
                . $endDate->format('d M Y');

        $existingInvoice = Invoice::query()
            ->where('account_id', $accountId)
            ->where('service_id', $service->id)
            ->whereDate(
                'coverage_start',
                $startDate->toDateString()
            )
            ->whereDate(
                'coverage_end',
                $endDate->toDateString()
            )
            ->exists();

        if ($existingInvoice) {
            return back()->with(
                'error',
                'Invoice untuk periode '
                . $period
                . ' sudah tersedia.'
            );
        }

        $setting = BillingSetting::query()
            ->where('account_id', $accountId)
            ->first();

        $invoicePrefix = $setting?->invoice_prefix ?? 'INV';

        $lastTenantInvoice = Invoice::query()
            ->where('account_id', $accountId)
            ->orderByDesc('id')
            ->first();

        $lastNumber = 0;

        if ($lastTenantInvoice?->invoice_number) {
            $parts = explode(
                '-',
                $lastTenantInvoice->invoice_number
            );

            $lastNumber = (int) end($parts);
        }

        $invoiceNumber = $invoicePrefix
            . '-'
            . now()->format('Ym')
            . '-'
            . str_pad(
                $lastNumber + 1,
                4,
                '0',
                STR_PAD_LEFT
            );

        $invoice = Invoice::query()->create([
            'account_id' => $accountId,
            'coverage_start' => $startDate->toDateString(),
            'coverage_end' => $endDate->toDateString(),
            'customer_id' => $service->customer_id,
            'service_id' => $service->id,
            'invoice_number' => $invoiceNumber,
            'period' => $period,
            'amount' => $service->price * $duration,
            'due_date' => $dueDate->toDateString(),
            'status' => 'UNPAID',
        ]);

        if ((bool) $setting?->wa_notification) {
            $this->sendInvoiceWhatsApp(
                invoice: $invoice,
                templateCode: 'invoice_generated',
                referenceSuffix: 'GENERATED',
                whatsAppSender: $whatsAppSender
            );
        }

        return back()->with(
            'success',
            'Invoice periode '
            . $period
            . ' berhasil dibuat.'
        );
    }

    /**
     * Tandai invoice sebagai dibayar.
     */
    public function pay(
        $id,
        $paymentMethod = 'MANUAL',
        $gatewayName = 'MANUAL PAYMENT',
        ?WhatsAppSenderService $whatsAppSender = null
    ) {
        $whatsAppSender ??= app(
            WhatsAppSenderService::class
        );

        $invoice = $this->findInvoiceForCurrentUser($id);

        if ($invoice->status === 'PAID') {
            return back()->with(
                'error',
                'Invoice already paid'
            );
        }

        Transaction::query()->create([
            'account_id' => $invoice->account_id,
            'invoice_id' => $invoice->id,
            'customer_id' => $invoice->customer_id,
            'payment_method' => $paymentMethod,
            'gateway_name' => $gatewayName,
            'transaction_reference' => 'MANUAL-' . time(),
            'amount' => $invoice->amount,
            'status' => 'SUCCESS',
            'paid_at' => now(),
        ]);

        $invoice->update([
            'status' => 'PAID',
            'paid_at' => now(),
            'payment_method' => $paymentMethod,
            'gateway_name' => $gatewayName,
        ]);

        $remainingInvoice = Invoice::query()
            ->where('account_id', $invoice->account_id)
            ->where('customer_id', $invoice->customer_id)
            ->where('status', 'UNPAID')
            ->count();

        if ($remainingInvoice === 0) {
            $services = CustomerService::query()
                ->where('account_id', $invoice->account_id)
                ->where('customer_id', $invoice->customer_id)
                ->get();

            foreach ($services as $service) {
                $service->update([
                    'member_status' => 'ACTIVE',
                    'status' => 'ACTIVE',
                ]);

                SuspendService::unsuspend($service);
            }
        }

        $setting = BillingSetting::query()
            ->where('account_id', $invoice->account_id)
            ->first();

        if ((bool) $setting?->wa_notification) {
            $this->sendInvoiceWhatsApp(
                invoice: $invoice,
                templateCode: 'payment_paid',
                referenceSuffix: 'PAID',
                whatsAppSender: $whatsAppSender
            );
        }

        return back()->with(
            'success',
            'Invoice paid successfully'
        );
    }

    /**
     * Membatalkan invoice.
     */
    public function cancel($id)
    {
        $invoice = $this->findInvoiceForCurrentUser(
            $id
        );

        Transaction::where(
            'account_id',
            $invoice->account_id
        )
            ->where(
                'invoice_id',
                $invoice->id
            )
            ->delete();

        $invoice->delete();

        return back()->with(
            'success',
            'Invoice cancelled successfully'
        );
    }

    /**
     * Detail invoice.
     */
    public function show($id)
    {
        $invoice = $this->findInvoiceForCurrentUser(
            $id,
            [
                'customer',
                'service',
                'transactions',
            ]
        );

        $service = CustomerService::where(
            'account_id',
            $invoice->account_id
        )
            ->find(
                $invoice->service_id
            );

        return view(
            'billing.invoice.show',
            compact(
                'invoice',
                'service'
            )
        );
    }

    /**
     * Mengirim reminder satu invoice.
     */
    public function sendReminder(
        $id,
        WhatsAppSenderService $whatsAppSender
    ) {
        $invoice = $this->findInvoiceForCurrentUser($id);

        $sent = $this->sendInvoiceWhatsApp(
            invoice: $invoice,
            templateCode: 'invoice_reminder',
            referenceSuffix: 'REMINDER-MANUAL',
            whatsAppSender: $whatsAppSender
        );

        return back()->with(
            $sent ? 'success' : 'error',
            $sent
                ? 'Reminder berhasil dikirim.'
                : 'Reminder gagal dikirim.'
        );
    }

    /**
     * Mengirim reminder beberapa invoice.
     */
    public function bulkReminder(
        Request $request,
        WhatsAppSenderService $whatsAppSender
    ) {
        $validated = $request->validate([
            'invoice_ids' => ['required', 'array'],
            'invoice_ids.*' => ['integer'],
        ]);

        $query = Invoice::query()
            ->whereIn(
                'id',
                $validated['invoice_ids']
            );

        $this->applyTenantFilter($query);

        $invoices = $query->get();

        if ($invoices->isEmpty()) {
            return back()->with(
                'error',
                'No accessible invoice selected'
            );
        }

        $sentCount = 0;
        $failedCount = 0;

        foreach ($invoices as $invoice) {
            $sent = $this->sendInvoiceWhatsApp(
                invoice: $invoice,
                templateCode: 'invoice_reminder',
                referenceSuffix: 'REMINDER-MANUAL',
                whatsAppSender: $whatsAppSender
            );

            if ($sent) {
                $sentCount++;
            } else {
                $failedCount++;
            }
        }

        return back()->with(
            $failedCount === 0 ? 'success' : 'warning',
            'Bulk reminder selesai. Sent: '
            . $sentCount
            . ', Failed: '
            . $failedCount
            . '.'
        );
    }

    /**
     * Cetak invoice PDF.
     */
    public function print($id)
    {
        $invoice = $this->findInvoiceForCurrentUser(
            $id,
            [
                'customer',
                'service',
                'transactions',
            ]
        );

        $service = CustomerService::where(
            'account_id',
            $invoice->account_id
        )
            ->find(
                $invoice->service_id
            );

        /*
        |--------------------------------------------------------------------------
        | COMPANY SETTING SESUAI TENANT INVOICE
        |--------------------------------------------------------------------------
        */

        $company = CompanySetting::where(
            'account_id',
            $invoice->account_id
        )->first();

        $pdf = Pdf::loadView(
            'pdf.invoice',
            compact(
                'invoice',
                'service',
                'company'
            )
        );

        return $pdf->stream(
            $invoice->invoice_number
            . '.pdf'
        );
    }

    /**
    /**
     * Mengirim WhatsApp dari session tenant
     * kepada customer milik tenant tersebut.
     */
    private function sendInvoiceWhatsApp(
        Invoice $invoice,
        string $templateCode,
        string $referenceSuffix,
        WhatsAppSenderService $whatsAppSender
    ): bool {
        try {
            $invoice->load([
                'account',
                'service.customer',
                'service.package',
                'service.nas',
            ]);

            $account = $invoice->account;
            $service = $invoice->service;
            $customer = $service?->customer;

            if (
                !$account
                || !$service
                || !$customer
                || blank($customer->phone)
            ) {
                Log::warning(
                    'Invoice WhatsApp dilewati karena data tidak lengkap.',
                    [
                        'invoice_id' => $invoice->id,
                        'invoice_number' => $invoice->invoice_number,
                        'account_id' => $invoice->account_id,
                    ]
                );

                return false;
            }

            $tenantValid =
                (int) $account->id === (int) $invoice->account_id
                && (int) $service->account_id === (int) $invoice->account_id
                && (int) $customer->account_id === (int) $invoice->account_id;

            if (!$tenantValid) {
                Log::error(
                    'Invoice WhatsApp dibatalkan karena tenant mismatch.',
                    [
                        'invoice_id' => $invoice->id,
                        'invoice_account_id' => $invoice->account_id,
                        'account_id' => $account->id,
                        'service_account_id' => $service->account_id,
                        'customer_account_id' => $customer->account_id,
                    ]
                );

                return false;
            }

            $message = WhatsAppTemplateService::render(
                code: $templateCode,
                invoice: $invoice,
                accountId: (int) $invoice->account_id
            );

            if (blank($message)) {
                Log::warning(
                    'Template WhatsApp invoice tidak tersedia atau tidak aktif.',
                    [
                        'invoice_id' => $invoice->id,
                        'invoice_number' => $invoice->invoice_number,
                        'account_id' => $invoice->account_id,
                        'template_code' => $templateCode,
                    ]
                );

                return false;
            }

            return $whatsAppSender
                ->sendFromAccountToCustomer(
                    senderAccount: $account,
                    customerName:
                        $customer->full_name
                        ?? $customer->name
                        ?? 'Customer',
                    customerPhone: $customer->phone,
                    message: $message,
                    reference:
                        $invoice->invoice_number
                        . '-'
                        . $referenceSuffix
                );
        } catch (\Throwable $exception) {
            Log::error(
                'Invoice WhatsApp Error.',
                [
                    'invoice_id' => $invoice->id,
                    'invoice_number' => $invoice->invoice_number,
                    'account_id' => $invoice->account_id,
                    'message' => $exception->getMessage(),
                    'file' => $exception->getFile(),
                    'line' => $exception->getLine(),
                ]
            );

            return false;
        }
    }

    /**
     * Tambahkan filter account_id pada query.
     *
     * SUPER_ADMIN melihat semua tenant.
     * User tenant hanya melihat account_id sendiri.
     */
    private function applyTenantFilter(
        Builder $query
    ): Builder {
        $loginUser = auth()->user();

        if ($loginUser->role === 'SUPER_ADMIN') {
            return $query;
        }

        if (is_null($loginUser->account_id)) {
            abort(
                403,
                'User is not connected to an account'
            );
        }

        return $query->where(
            $query->getModel()->qualifyColumn(
                'account_id'
            ),
            $loginUser->account_id
        );
    }

    /**
     * Mencari invoice yang boleh diakses user login.
     */
    private function findInvoiceForCurrentUser(
        $id,
        array $relations = []
    ): Invoice {
        $query = Invoice::query();

        if (!empty($relations)) {
            $query->with($relations);
        }

        $this->applyTenantFilter($query);

        return $query->findOrFail($id);
    }

    /**
     * Mencari service yang boleh diakses user login.
     */
    private function findServiceForCurrentUser(
        $id
    ): CustomerService {
        $query = CustomerService::with(
            'customer'
        );

        $this->applyTenantFilter($query);

        return $query->findOrFail($id);
    }
}