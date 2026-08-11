<?php

namespace App\Http\Controllers\Api\Mobile\V1;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Daftar invoice milik customer login.
     */
    public function index(Request $request): JsonResponse
    {
        $customer = $request->user();

        if (! $customer) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Customer tidak terautentikasi.',
                ],
                401
            );
        }

        $invoices = Invoice::query()
            ->where(
                'customer_id',
                $customer->id
            )
            ->orderByDesc('due_date')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'success' => true,

            'data' => [
                'invoices' => $invoices
                    ->map(
                        function (Invoice $invoice) {
                            return [
                                'id' =>
                                    $invoice->id,

                                'invoice_number' =>
                                    $invoice->invoice_number,

                                'period' =>
                                    $invoice->period,

                                'amount' =>
                                    (float) $invoice->amount,

                                'due_date' =>
                                    $invoice->due_date
                                        ?->format('Y-m-d'),

                                'paid_at' =>
                                    $invoice->paid_at
                                        ?->toISOString(),

                                'status' =>
                                    $invoice->status,

                                'payment_method' =>
                                    $invoice->payment_method,

                                'gateway_name' =>
                                    $invoice->gateway_name,

                                'coverage_start' =>
                                    $invoice->coverage_start
                                        ?->format('Y-m-d'),

                                'coverage_end' =>
                                    $invoice->coverage_end
                                        ?->format('Y-m-d'),
                            ];
                        }
                    )
                    ->values(),
            ],
        ]);
    }

    /**
     * Detail invoice milik customer login.
     */
    public function show(
        Request $request,
        Invoice $invoice
    ): JsonResponse {
        $customer = $request->user();

        if (! $customer) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Customer tidak terautentikasi.',
                ],
                401
            );
        }

        /*
        |--------------------------------------------------------------------------
        | SECURITY CHECK
        |--------------------------------------------------------------------------
        |
        | Customer hanya boleh melihat invoice miliknya sendiri.
        |
        */

        if (
            (int) $invoice->customer_id
            !== (int) $customer->id
        ) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Invoice tidak ditemukan.',
                ],
                404
            );
        }

        $invoice->load([
            'service',
            'latestPaymentTransaction',
        ]);

        return response()->json([
            'success' => true,

            'data' => [
                'invoice' => [
                    'id' =>
                        $invoice->id,

                    'invoice_number' =>
                        $invoice->invoice_number,

                    'period' =>
                        $invoice->period,

                    'amount' =>
                        (float) $invoice->amount,

                    'due_date' =>
                        $invoice->due_date
                            ?->format('Y-m-d'),

                    'paid_at' =>
                        $invoice->paid_at
                            ?->toISOString(),

                    'status' =>
                        $invoice->status,

                    'payment_method' =>
                        $invoice->payment_method,

                    'gateway_name' =>
                        $invoice->gateway_name,

                    'coverage_start' =>
                        $invoice->coverage_start
                            ?->format('Y-m-d'),

                    'coverage_end' =>
                        $invoice->coverage_end
                            ?->format('Y-m-d'),
                ],

                'service' => $invoice->service
                    ? [
                        'id' =>
                            $invoice->service->id,

                        'service_type' =>
                            $invoice->service->service_type,

                        'service_name' =>
                            $invoice->service->service_name,

                        'package_name' =>
                            $invoice->service->package_name,

                        'username' =>
                            $invoice->service->username,

                        'billing_type' =>
                            $invoice->service->billing_type,

                        'billing_mode' =>
                            $invoice->service->billing_mode,

                        'status' =>
                            $invoice->service->status,
                    ]
                    : null,

                'payment_transaction' =>
                    $invoice->latestPaymentTransaction
                        ? [
                            'id' =>
                                $invoice
                                    ->latestPaymentTransaction
                                    ->id,

                            'status' =>
                                $invoice
                                    ->latestPaymentTransaction
                                    ->status,

                            'provider' =>
                                $invoice
                                    ->latestPaymentTransaction
                                    ->provider
                                    ?? null,

                            'payment_channel' =>
                                $invoice
                                    ->latestPaymentTransaction
                                    ->payment_channel
                                    ?? null,

                            'checkout_url' =>
                                $invoice
                                    ->latestPaymentTransaction
                                    ->checkout_url
                                    ?? null,
                        ]
                        : null,
            ],
        ]);
    }
}