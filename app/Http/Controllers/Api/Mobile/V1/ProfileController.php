<?php

namespace App\Http\Controllers\Api\Mobile\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Menampilkan profile customer yang sedang login
     * melalui Sanctum Mobile API.
     */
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

        $service = $customer
            ->services()
            ->latest()
            ->first();

        return response()->json([
            'success' => true,

            'data' => [
                'customer' => [
                    'id' => $customer->id,

                    'display_id' => sprintf(
                        'CUST-%04d',
                        $customer->id
                    ),

                    'customer_code' =>
                        $customer->customer_code,

                    'full_name' =>
                        $customer->full_name,

                    'email' =>
                        $customer->email,

                    'phone' =>
                        $customer->phone,

                    'address' =>
                        $customer->address,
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
                    ]
                    : null,
            ],
        ]);
    }
}