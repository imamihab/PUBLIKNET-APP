<?php

namespace App\Services\Payments\Contracts;

use App\Models\PaymentGateway;

interface PaymentGatewayInterface
{
    public function __construct(
        PaymentGateway $gateway
    );

    /**
     * Mengambil daftar metode pembayaran provider.
     */
    public function getPaymentChannels(): array;

    /**
     * Membuat transaksi pembayaran.
     */
    public function createTransaction(
        array $payload
    ): array;

    /**
     * Memeriksa status transaksi.
     */
    public function getTransactionDetail(
        string $reference
    ): array;

    /**
     * Memvalidasi signature callback provider.
     */
    public function verifyCallback(
        string $rawBody,
        ?string $signature
    ): bool;
}