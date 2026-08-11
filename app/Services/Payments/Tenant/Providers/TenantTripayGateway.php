<?php

namespace App\Services\Payments\Tenant\Providers;

use App\Models\TenantPaymentGateway;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class TenantTripayGateway
{
    public function __construct(
        protected TenantPaymentGateway $gateway
    ) {
    }

    public function getPaymentChannels(): array
    {
        $response = $this->client()->get(
            $this->paymentChannelUrl()
        );

        $data = $response->json();

        if (
            !$response->successful()
            ||
            !is_array($data)
            ||
            ($data['success'] ?? false) !== true
        ) {
            throw new RuntimeException(
                $this->errorMessage(
                    $response->status(),
                    $data
                )
            );
        }

        return $data['data'] ?? [];
    }

    public function createTransaction(
        array $payload
    ): array {
        $merchantCode =
            $this->gateway->merchant_code;

        $privateKey =
            $this->gateway->private_key;

        if (!$merchantCode) {
            throw new RuntimeException(
                'Merchant Code Tripay belum dikonfigurasi.'
            );
        }

        if (!$privateKey) {
            throw new RuntimeException(
                'Private Key Tripay belum dikonfigurasi.'
            );
        }

        $merchantRef = (string) (
            $payload['merchant_ref']
            ?? ''
        );

        $amount = (int) (
            $payload['amount']
            ?? 0
        );

        if ($merchantRef === '') {
            throw new RuntimeException(
                'Merchant reference wajib diisi.'
            );
        }

        if ($amount <= 0) {
            throw new RuntimeException(
                'Nominal transaksi harus lebih dari nol.'
            );
        }

        $signature = hash_hmac(
            'sha256',
            $merchantCode
                . $merchantRef
                . $amount,
            $privateKey
        );

        $requestPayload = [
            'method' =>
                $payload['method'],

            'merchant_ref' =>
                $merchantRef,

            'amount' =>
                $amount,

            'customer_name' =>
                $payload['customer_name'],

            'customer_email' =>
                $payload['customer_email'],

            'customer_phone' =>
                $payload['customer_phone'],

            'order_items' =>
                $payload['order_items'],

            'return_url' =>
                $payload['return_url']
                ?? null,

            'expired_time' =>
                $payload['expired_time']
                ?? null,

            'signature' =>
                $signature,
        ];

        $requestPayload = array_filter(
            $requestPayload,
            static fn ($value) =>
                $value !== null
        );

        $response = $this->client()->post(
            $this->createTransactionUrl(),
            $requestPayload
        );

        $data = $response->json();

        if (
            !$response->successful()
            ||
            !is_array($data)
            ||
            ($data['success'] ?? false) !== true
        ) {
            throw new RuntimeException(
                $this->errorMessage(
                    $response->status(),
                    $data
                )
            );
        }

        return $data['data'] ?? [];
    }

    public function getTransactionDetail(
        string $reference
    ): array {
        if ($reference === '') {
            throw new RuntimeException(
                'Reference transaksi wajib diisi.'
            );
        }

        $response = $this->client()->get(
            $this->transactionDetailUrl(),
            [
                'reference' =>
                    $reference,
            ]
        );

        $data = $response->json();

        if (
            !$response->successful()
            ||
            !is_array($data)
            ||
            ($data['success'] ?? false) !== true
        ) {
            throw new RuntimeException(
                $this->errorMessage(
                    $response->status(),
                    $data
                )
            );
        }

        return $data['data'] ?? [];
    }

    public function verifyCallback(
        string $rawBody,
        ?string $signature
    ): bool {
        if (
            !$signature
            ||
            !$this->gateway->private_key
        ) {
            return false;
        }

        $expectedSignature = hash_hmac(
            'sha256',
            $rawBody,
            $this->gateway->private_key
        );

        return hash_equals(
            $expectedSignature,
            $signature
        );
    }

    protected function client(): PendingRequest
    {
        if (!$this->gateway->api_key) {
            throw new RuntimeException(
                'API Key Tripay belum dikonfigurasi.'
            );
        }

        return Http::acceptJson()
            ->asJson()
            ->withToken(
                $this->gateway->api_key
            )
            ->connectTimeout(10)
            ->timeout(30)
            ->retry(
                2,
                500,
                throw: false
            );
    }

    protected function baseUrl(): string
    {
        return $this->gateway->environment
            ===
            'PRODUCTION'
                ? 'https://tripay.co.id/api'
                : 'https://tripay.co.id/api-sandbox';
    }

    protected function paymentChannelUrl(): string
    {
        return $this->baseUrl()
            . '/merchant/payment-channel';
    }

    protected function createTransactionUrl(): string
    {
        return $this->baseUrl()
            . '/transaction/create';
    }

    protected function transactionDetailUrl(): string
    {
        return $this->baseUrl()
            . '/transaction/detail';
    }

    protected function errorMessage(
        int $status,
        mixed $data
    ): string {
        $providerMessage =
            is_array($data)
                ? (
                    $data['message']
                    ?? $data['error']
                    ?? null
                )
                : null;

        return 'Tripay API gagal. HTTP '
            . $status
            . ': '
            . (
                $providerMessage
                ?: 'Respons provider tidak valid.'
            );
    }
}