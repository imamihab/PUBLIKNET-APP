<?php

namespace App\Services\Payments;

use App\Models\PaymentGateway;
use App\Services\Payments\Contracts\PaymentGatewayInterface;
use App\Services\Payments\Providers\TripayGateway;
use RuntimeException;

class PaymentGatewayFactory
{
    public function make(
        PaymentGateway $gateway
    ): PaymentGatewayInterface {
        return match (
            strtoupper($gateway->provider)
        ) {
            'TRIPAY' => new TripayGateway($gateway),

            'MIDTRANS' => throw new RuntimeException(
                'Adapter Midtrans belum tersedia.'
            ),

            'XENDIT' => throw new RuntimeException(
                'Adapter Xendit belum tersedia.'
            ),

            default => throw new RuntimeException(
                'Provider payment gateway tidak didukung: '
                . $gateway->provider
            ),
        };
    }

    public function default(): PaymentGatewayInterface
    {
        $gateway = PaymentGateway::query()
            ->active()
            ->default()
            ->first();

        if (!$gateway) {
            throw new RuntimeException(
                'Payment gateway default yang aktif belum dikonfigurasi.'
            );
        }

        return $this->make($gateway);
    }

    public function defaultModel(): PaymentGateway
    {
        $gateway = PaymentGateway::query()
            ->active()
            ->default()
            ->first();

        if (!$gateway) {
            throw new RuntimeException(
                'Payment gateway default yang aktif belum dikonfigurasi.'
            );
        }

        return $gateway;
    }
}