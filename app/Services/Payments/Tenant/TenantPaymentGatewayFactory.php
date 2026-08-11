<?php

namespace App\Services\Payments\Tenant;

use App\Models\TenantPaymentGateway;
use App\Services\Payments\Tenant\Providers\TenantTripayGateway;
use RuntimeException;

class TenantPaymentGatewayFactory
{
    public static function make(
        TenantPaymentGateway $gateway
    ): object {
        return match (
            strtoupper(
                $gateway->provider
            )
        ) {
            'TRIPAY' =>
                new TenantTripayGateway(
                    $gateway
                ),

            'XENDIT' =>
                throw new RuntimeException(
                    'Integrasi Xendit belum tersedia.'
                ),

            'MIDTRANS' =>
                throw new RuntimeException(
                    'Integrasi Midtrans belum tersedia.'
                ),

            default =>
                throw new RuntimeException(
                    'Provider payment gateway tidak didukung.'
                ),
        };
    }
}