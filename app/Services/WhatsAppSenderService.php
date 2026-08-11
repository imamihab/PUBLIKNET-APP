<?php

namespace App\Services;

use App\Models\Account;
use App\Models\WhatsAppLog;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Throwable;

class WhatsAppSenderService
{
    public function sendToAccount(
        Account $account,
        string $message,
        ?string $reference = null,
        ?WhatsAppLog $existingLog = null
    ): bool {
        return $this->send(
            senderSessionId: (int) $account->id,
            logAccountId: (int) $account->id,
            recipientName: $account->name,
            recipientPhone: $account->phone,
            message: $message,
            reference: $reference,
            existingLog: $existingLog
        );
    }

    public function sendFromAccountToCustomer(
        Account $senderAccount,
        string $customerName,
        ?string $customerPhone,
        string $message,
        ?string $reference = null,
        ?WhatsAppLog $existingLog = null
    ): bool {
        return $this->send(
            senderSessionId: (int) $senderAccount->id,
            logAccountId: (int) $senderAccount->id,
            recipientName: $customerName,
            recipientPhone: $customerPhone,
            message: $message,
            reference: $reference,
            existingLog: $existingLog
        );
    }

    public function sendFromTenantToCustomer(
        Account $senderAccount,
        string $customerName,
        ?string $customerPhone,
        string $message,
        ?string $reference = null,
        ?WhatsAppLog $existingLog = null
    ): bool {
        return $this->sendFromAccountToCustomer(
            senderAccount: $senderAccount,
            customerName: $customerName,
            customerPhone: $customerPhone,
            message: $message,
            reference: $reference,
            existingLog: $existingLog
        );
    }

    public function sendFromPlatformToAccount(
        Account $recipientAccount,
        string $message,
        ?string $reference = null,
        ?WhatsAppLog $existingLog = null
    ): bool {
        return $this->send(
            senderSessionId: $this->platformSessionId(),
            logAccountId: null,
            recipientName: $recipientAccount->name,
            recipientPhone: $recipientAccount->phone,
            message: $message,
            reference: $reference,
            existingLog: $existingLog
        );
    }

    protected function send(
        int $senderSessionId,
        ?int $logAccountId,
        string $recipientName,
        ?string $recipientPhone,
        string $message,
        ?string $reference = null,
        ?WhatsAppLog $existingLog = null
    ): bool {
        $phone = $this->normalizePhone(
            $recipientPhone
        );

        if (!$phone) {
            $this->saveLog(
                existingLog: $existingLog,
                accountId: $logAccountId,
                recipientName: $recipientName,
                phone: $recipientPhone ?: '-',
                message: $message,
                status: 'FAILED',
                reference: $reference ?: 'SKIPPED_NO_PHONE'
            );

            return false;
        }

        $status = 'FAILED';
        $logReference = $reference;

        try {
            $response = Http::connectTimeout(5)
                ->timeout(20)
                ->retry(
                    2,
                    1000,
                    throw: false
                )
                ->acceptJson()
                ->post(
                    $this->endpoint(
                        $senderSessionId
                    ),
                    [
                        'number' => $phone,
                        'message' => $message,
                    ]
                );

            $status = $this->responseWasSent(
                $response
            )
                ? 'SENT'
                : 'FAILED';

            $gatewayReference =
                $response->json('reference')
                ?? $response->json('id')
                ?? $response->json('messageId')
                ?? null;

            if (!$logReference) {
                $logReference =
                    $gatewayReference;
            }

            if (
                $status === 'FAILED'
                && !$logReference
            ) {
                $logReference =
                    'HTTP_' . $response->status();
            }
        } catch (Throwable $exception) {
            report($exception);

            $status = 'FAILED';

            $logReference =
                $logReference
                ?: 'EXCEPTION_'
                . class_basename($exception);
        }

        $this->saveLog(
            existingLog: $existingLog,
            accountId: $logAccountId,
            recipientName: $recipientName,
            phone: $phone,
            message: $message,
            status: $status,
            reference: $logReference
        );

        return $status === 'SENT';
    }

    protected function responseWasSent(
        Response $response
    ): bool {
        if (!$response->successful()) {
            return false;
        }

        $success =
            $response->json('success');

        if ($success !== null) {
            return filter_var(
                $success,
                FILTER_VALIDATE_BOOLEAN
            );
        }

        $status = strtolower(
            (string) (
                $response->json('status')
                ?? ''
            )
        );

        if (
            in_array(
                $status,
                [
                    'failed',
                    'error',
                    'disconnected',
                    'not_connected',
                ],
                true
            )
        ) {
            return false;
        }

        return true;
    }

    /**
     * Membuat log baru pada pengiriman pertama atau memperbarui
     * historical yang sama ketika pengiriman FAILED dicoba ulang.
     */
    protected function saveLog(
        ?WhatsAppLog $existingLog,
        ?int $accountId,
        string $recipientName,
        string $phone,
        string $message,
        string $status,
        ?string $reference
    ): void {
        try {
            $payload = [
                'account_id' => $accountId,
                'customer_name' => $recipientName,
                'phone_number' => $phone,
                'message' => $message,
                'status' => $status,
                'reference' => $reference,
            ];

            if ($existingLog) {
                $existingLog->fill(
                    $payload
                );

                /*
                 * Memastikan updated_at berubah pada setiap retry,
                 * termasuk jika payload akhirnya sama seperti sebelumnya.
                 */
                $existingLog->touch();
                $existingLog->save();

                return;
            }

            WhatsAppLog::query()->create(
                $payload
            );
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    protected function endpoint(
        int $senderSessionId
    ): string {
        return $this->baseUrl()
            . '/send-message/'
            . $senderSessionId;
    }

    protected function baseUrl(): string
    {
        return rtrim(
            config(
                'services.whatsapp.base_url',
                'http://172.4.1.3:3001'
            ),
            '/'
        );
    }

    protected function platformSessionId(): int
    {
        return (int) config(
            'services.whatsapp.platform_session_id',
            999999
        );
    }

    protected function normalizePhone(
        ?string $phone
    ): ?string {
        if (blank($phone)) {
            return null;
        }

        $phone = preg_replace(
            '/[^0-9]/',
            '',
            $phone
        );

        if (!$phone) {
            return null;
        }

        if (str_starts_with($phone, '0')) {
            $phone =
                '62' . substr($phone, 1);
        }

        if (str_starts_with($phone, '8')) {
            $phone =
                '62' . $phone;
        }

        if (!str_starts_with($phone, '62')) {
            return null;
        }

        if (
            strlen($phone) < 10
            || strlen($phone) > 16
        ) {
            return null;
        }

        return $phone;
    }
}