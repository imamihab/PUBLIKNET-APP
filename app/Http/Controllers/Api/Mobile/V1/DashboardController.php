<?php

namespace App\Http\Controllers\Api\Mobile\V1;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class DashboardController extends Controller
{
    public function show(Request $request): JsonResponse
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

        /*
        |--------------------------------------------------------------------------
        | SERVICE TERBARU
        |--------------------------------------------------------------------------
        */

        $service = $customer
            ->services()
            ->latest()
            ->first();

        /*
        |--------------------------------------------------------------------------
        | INVOICE BELUM DIBAYAR
        |--------------------------------------------------------------------------
        */

        $unpaidInvoiceCount = Invoice::query()
            ->where(
                'customer_id',
                $customer->id
            )
            ->where(
                'status',
                'UNPAID'
            )
            ->count();

        /*
        |--------------------------------------------------------------------------
        | TAGIHAN AKTIF / TERDEKAT
        |--------------------------------------------------------------------------
        */

        $currentInvoice = Invoice::query()
            ->where(
                'customer_id',
                $customer->id
            )
            ->where(
                'status',
                'UNPAID'
            )
            ->orderBy('due_date')
            ->orderByDesc('id')
            ->first();

        /*
        |--------------------------------------------------------------------------
        | PPP ONLINE STATUS
        |--------------------------------------------------------------------------
        */

        $pppOnline = false;

        if ($service?->username) {
            try {
                $pppOnline = DB::connection('radius')
                    ->table('radacct')
                    ->where(
                        'username',
                        $service->username
                    )
                    ->whereNull(
                        'acctstoptime'
                    )
                    ->exists();
            } catch (Throwable $exception) {
                report($exception);

                $pppOnline = false;
            }
        }

        return response()->json([
            'success' => true,

            'data' => [

                'customer' => [
                    'id' =>
                        $customer->id,

                    'display_id' =>
                        sprintf(
                            'CUST-%04d',
                            $customer->id
                        ),

                    'customer_code' =>
                        $customer->customer_code,

                    'full_name' =>
                        $customer->full_name,
                ],

                'service' => $service
                    ? [
                        'id' =>
                            $service->id,

                        'service_type' =>
                            $service->service_type,

                        'service_name' =>
                            $service->service_name,

                        'package_name' =>
                            $service->package_name,

                        'username' =>
                            $service->username,

                        'ip_address' =>
                            $service->ip_address,

                        'router_name' =>
                            $service->router_name,

                        'billing_type' =>
                            $service->billing_type,

                        'billing_mode' =>
                            $service->billing_mode,

                        'activation_date' =>
                            $service->activation_date
                                ?->format('Y-m-d'),

                        'expired_date' =>
                            $service->expired_date
                                ?->format('Y-m-d'),

                        'next_invoice_date' =>
                            $service->next_invoice_date
                                ?->format('Y-m-d'),

                        'status' =>
                            $service->status,

                        'ppp_online' =>
                            $pppOnline,
                    ]
                    : null,

                'billing' => [
                    'unpaid_invoice_count' =>
                        $unpaidInvoiceCount,

                    'current_invoice' =>
                        $currentInvoice
                            ? [
                                'id' =>
                                    $currentInvoice->id,

                                'invoice_number' =>
                                    $currentInvoice
                                        ->invoice_number,

                                'period' =>
                                    $currentInvoice
                                        ->period,

                                'amount' =>
                                    (float)
                                    $currentInvoice
                                        ->amount,

                                'due_date' =>
                                    $currentInvoice
                                        ->due_date
                                        ?->format('Y-m-d'),

                                'status' =>
                                    $currentInvoice
                                        ->status,

                                'coverage_start' =>
                                    $currentInvoice
                                        ->coverage_start
                                        ?->format('Y-m-d'),

                                'coverage_end' =>
                                    $currentInvoice
                                        ->coverage_end
                                        ?->format('Y-m-d'),
                            ]
                            : null,
                ],
            ],
        ]);
    }
}