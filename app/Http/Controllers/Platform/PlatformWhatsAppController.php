<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\WhatsAppLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Throwable;

class PlatformWhatsAppController extends Controller
{
    /**
     * Halaman utama WhatsApp Platform.
     */
    public function index(): View
    {
        $this->ensureSuperAdmin();

        /*
         * account_id NULL menandakan pesan dikirim
         * menggunakan session WhatsApp platform.
         */
        $logs = WhatsAppLog::query()
            ->whereNull('account_id')
            ->latest('id')
            ->paginate(50);

        return view(
            'platform.whatsapp.index',
            compact('logs')
        );
    }

    /**
     * Mengambil status session WhatsApp platform.
     */
    public function status(): JsonResponse
    {
        $this->ensureSuperAdmin();

        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->get(
                    $this->gatewayBaseUrl()
                    . '/status/'
                    . $this->platformSessionId()
                );

            if (!$response->successful()) {
                return response()->json(
                    [
                        'connected' => false,
                        'message' =>
                            'WhatsApp Gateway returned HTTP '
                            . $response->status(),
                    ],
                    $response->status()
                );
            }

            return response()->json(
                $response->json()
            );
        } catch (Throwable $exception) {
            report($exception);

            return response()->json(
                [
                    'connected' => false,
                    'message' =>
                        'WhatsApp Gateway tidak dapat dihubungi.',
                ],
                503
            );
        }
    }

    /**
     * Mengambil QR session WhatsApp platform.
     */
    public function qr(): JsonResponse
    {
        $this->ensureSuperAdmin();

        try {
            $response = Http::timeout(15)
                ->acceptJson()
                ->get(
                    $this->gatewayBaseUrl()
                    . '/qr/'
                    . $this->platformSessionId()
                );

            if (!$response->successful()) {
                return response()->json(
                    [
                        'connected' => false,
                        'qr' => null,
                        'message' =>
                            'WhatsApp Gateway returned HTTP '
                            . $response->status(),
                    ],
                    $response->status()
                );
            }

            return response()->json(
                $response->json()
            );
        } catch (Throwable $exception) {
            report($exception);

            return response()->json(
                [
                    'connected' => false,
                    'qr' => null,
                    'message' =>
                        'QR WhatsApp tidak dapat diambil.',
                ],
                503
            );
        }
    }

    /**
     * Memutus session WhatsApp platform.
     */
    public function disconnect(): JsonResponse
    {
        $this->ensureSuperAdmin();

        try {
            $response = Http::timeout(15)
                ->acceptJson()
                ->post(
                    $this->gatewayBaseUrl()
                    . '/disconnect/'
                    . $this->platformSessionId()
                );

            if (!$response->successful()) {
                return response()->json(
                    [
                        'success' => false,
                        'message' =>
                            'WhatsApp Gateway returned HTTP '
                            . $response->status(),
                    ],
                    $response->status()
                );
            }

            return response()->json([
                'success' => true,
                'message' =>
                    'Session WhatsApp Platform berhasil diputus.',
                'data' =>
                    $response->json(),
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json(
                [
                    'success' => false,
                    'message' =>
                        'WhatsApp Gateway tidak dapat dihubungi.',
                ],
                503
            );
        }
    }

    /**
     * Mengirim ulang satu pesan platform.
     */
    public function resend(
        WhatsAppLog $whatsAppLog
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        /*
         * Super Admin hanya boleh resend log platform.
         */
        abort_if(
            !is_null($whatsAppLog->account_id),
            404
        );

        try {
            $response = Http::timeout(20)
                ->acceptJson()
                ->post(
                    $this->gatewayBaseUrl()
                    . '/send-message/'
                    . $this->platformSessionId(),
                    [
                        'number' =>
                            $whatsAppLog->phone_number,

                        'message' =>
                            $whatsAppLog->message,
                    ]
                );

            $status = $response->successful()
                ? 'SENT'
                : 'FAILED';

            $reference =
                $response->json('reference')
                ?? $response->json('id')
                ?? $response->json('messageId')
                ?? (
                    $response->successful()
                        ? $whatsAppLog->reference
                        : 'HTTP_' . $response->status()
                );

            $whatsAppLog->update([
                'status' =>
                    $status,

                'reference' =>
                    $reference,
            ]);

            if ($status === 'SENT') {
                return back()->with(
                    'success',
                    'Pesan WhatsApp berhasil dikirim ulang.'
                );
            }

            return back()->with(
                'error',
                'Pesan WhatsApp gagal dikirim ulang.'
            );
        } catch (Throwable $exception) {
            report($exception);

            $whatsAppLog->update([
                'status' =>
                    'FAILED',

                'reference' =>
                    'EXCEPTION_'
                    . class_basename($exception),
            ]);

            return back()->with(
                'error',
                'WhatsApp Gateway tidak dapat dihubungi.'
            );
        }
    }

    /**
     * Menghapus log platform.
     */
    public function destroy(
        WhatsAppLog $whatsAppLog
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        abort_if(
            !is_null($whatsAppLog->account_id),
            404
        );

        $whatsAppLog->delete();

        return back()->with(
            'success',
            'Log WhatsApp berhasil dihapus.'
        );
    }

    /**
     * Base URL WhatsApp Gateway.
     */
    private function gatewayBaseUrl(): string
    {
        return rtrim(
            config(
                'services.whatsapp.base_url',
                'http://172.4.1.3:3001'
            ),
            '/'
        );
    }

    /**
     * Session numerik khusus Super Admin/platform.
     */
    private function platformSessionId(): int
    {
        return (int) config(
            'services.whatsapp.platform_session_id',
            999999
        );
    }

    /**
     * Memastikan akses hanya untuk Super Admin.
     */
    private function ensureSuperAdmin(): void
    {
        $user = auth()->user();

        abort_if(
            !$user
            || $user->role !== 'SUPER_ADMIN',
            403
        );
    }
}