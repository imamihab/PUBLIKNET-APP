<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\WhatsAppLog;
use App\Models\WhatsAppTemplate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Throwable;

class WhatsAppController extends Controller
{
    /**
     * Halaman broadcast dan log WhatsApp.
     */
    public function index()
    {
        $query = WhatsAppLog::query();

        $this->applyTenantFilter($query);

        $logs = $query
            ->orderByDesc('id')
            ->limit(100)
            ->get();

        return view(
            'settings.whatsapp',
            compact('logs')
        );
    }

    /**
     * Broadcast pesan kepada customer dalam tenant login.
     */
    public function broadcast(Request $request)
    {
        $loginUser = auth()->user();

        /*
         * Super Admin belum memiliki tenant selector.
         * Mencegah broadcast tidak sengaja ke seluruh tenant.
         */
        if ($loginUser->role === 'SUPER_ADMIN') {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Use a tenant admin account to send broadcast messages.'
                );
        }

        if (is_null($loginUser->account_id)) {
            abort(
                403,
                'User is not connected to an account'
            );
        }

        $validated = $request->validate([
            'target' => [
                'required',
                Rule::in([
                    'ALL',
                    'ACTIVE',
                    'SUSPEND',
                    'UNPAID',
                ]),
            ],

            'message' => [
                'required',
                'string',
                'min:3',
                'max:5000',
            ],
        ]);

        $customersQuery = Customer::query()
            ->where(
                'account_id',
                $loginUser->account_id
            );

        switch ($validated['target']) {
            case 'ACTIVE':
                $customersQuery->whereHas(
                    'services',
                    function ($query) use ($loginUser) {
                        $query
                            ->where(
                                'account_id',
                                $loginUser->account_id
                            )
                            ->where(
                                'member_status',
                                'ACTIVE'
                            );
                    }
                );
                break;

            case 'SUSPEND':
                $customersQuery->whereHas(
                    'services',
                    function ($query) use ($loginUser) {
                        $query
                            ->where(
                                'account_id',
                                $loginUser->account_id
                            )
                            ->where(
                                'member_status',
                                'SUSPEND'
                            );
                    }
                );
                break;

            case 'UNPAID':
                $customersQuery->whereHas(
                    'invoices',
                    function ($query) use ($loginUser) {
                        $query
                            ->where(
                                'account_id',
                                $loginUser->account_id
                            )
                            ->where(
                                'status',
                                'UNPAID'
                            );
                    }
                );
                break;

            case 'ALL':
            default:
                /*
                 * Tidak perlu filter tambahan.
                 * Filter account_id sudah diterapkan.
                 */
                break;
        }

        $customers = $customersQuery->get();

        if ($customers->isEmpty()) {
            return back()->with(
                'error',
                'No customers matched the selected broadcast target.'
            );
        }

        $sentCount = 0;
        $failedCount = 0;
        $skippedCount = 0;

        foreach ($customers as $customer) {
            if (blank($customer->phone)) {
                $skippedCount++;

                continue;
            }

            $status = 'FAILED';
            $reference = null;

            try {
                $response = Http::timeout(20)
                    ->post(
                        $this->whatsAppEndpoint(),
                        [
                            'number' =>
                                $customer->phone,

                            'message' =>
                                $validated['message'],
                        ]
                    );

                $status = $response->successful()
                    ? 'SENT'
                    : 'FAILED';

                $reference = $response->json('reference')
                    ?? $response->json('id')
                    ?? null;
            } catch (Throwable $exception) {
                report($exception);

                $status = 'FAILED';
            }

            WhatsAppLog::create([
                'account_id' =>
                    $loginUser->account_id,

                'customer_name' =>
                    $customer->full_name,

                'phone_number' =>
                    $customer->phone,

                'message' =>
                    $validated['message'],

                'status' =>
                    $status,

                'reference' =>
                    $reference,
            ]);

            if ($status === 'SENT') {
                $sentCount++;
            } else {
                $failedCount++;
            }
        }

        return back()->with(
            'success',
            "Broadcast completed. Sent: {$sentCount}, Failed: {$failedCount}, Skipped: {$skippedCount}."
        );
    }

    /**
     * Halaman template WhatsApp.
     */
    public function templates()
    {
        $query = WhatsAppTemplate::query();

        $this->applyTenantFilter($query);

        $templates = $query
            ->orderBy('name')
            ->get();

        return view(
            'settings.whatsapp-template',
            compact('templates')
        );
    }

    /**
     * Memperbarui template WhatsApp tenant.
     */
    public function saveTemplate(Request $request)
    {
        $validated = $request->validate([
            'template_id' => [
                'required',
                'integer',
            ],

            'message' => [
                'required',
                'string',
                'min:3',
                'max:5000',
            ],
        ]);

        $query = WhatsAppTemplate::query();

        $this->applyTenantFilter($query);

        $template = $query->findOrFail(
            $validated['template_id']
        );

        $template->update([
            'message' =>
                $validated['message'],
        ]);

        return back()->with(
            'success',
            'Template updated successfully'
        );
    }

    /**
     * Mengirim ulang log WhatsApp terpilih.
     */
    public function resend(Request $request)
    {
        $validated = $request->validate([
            'ids' => [
                'required',
                'array',
                'min:1',
            ],

            'ids.*' => [
                'required',
                'integer',
                'distinct',
            ],
        ]);

        $ids = collect($validated['ids'])
            ->filter(
                fn ($id) => is_numeric($id)
            )
            ->map(
                fn ($id) => (int) $id
            )
            ->unique()
            ->values()
            ->all();

        $accessibleQuery = WhatsAppLog::query()
            ->whereIn('id', $ids);

        $this->applyTenantFilter(
            $accessibleQuery
        );

        $accessibleLogs = $accessibleQuery
            ->get();

        if ($accessibleLogs->isEmpty()) {
            return back()->with(
                'error',
                'Tidak ada pesan yang dapat diakses dari pilihan tersebut.'
            );
        }

        $failedLogs = $accessibleLogs
            ->where('status', 'FAILED')
            ->values();

        $skippedSentCount = $accessibleLogs
            ->where('status', 'SENT')
            ->count();

        if ($failedLogs->isEmpty()) {
            return back()->with(
                'error',
                'Tidak ada pesan FAILED yang dapat dikirim ulang. Pesan SENT tidak dikirim ulang.'
            );
        }

        $sentCount = 0;
        $failedCount = 0;

        foreach ($failedLogs as $log) {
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
                        $this->whatsAppEndpoint(),
                        [
                            'number' =>
                                $log->phone_number,

                            'message' =>
                                $log->message,
                        ]
                    );

                $success = $response->successful()
                    && (
                        $response->json('success') === null
                        || filter_var(
                            $response->json('success'),
                            FILTER_VALIDATE_BOOLEAN
                        )
                    );

                $status = $success
                    ? 'SENT'
                    : 'FAILED';

                $reference = $response->json('reference')
                    ?? $response->json('id')
                    ?? $response->json('messageId')
                    ?? $log->reference;

                $log->update([
                    'status' =>
                        $status,

                    'reference' =>
                        $reference,
                ]);
            } catch (Throwable $exception) {
                report($exception);

                $status = 'FAILED';

                $log->update([
                    'status' =>
                        'FAILED',
                ]);
            }

            if ($status === 'SENT') {
                $sentCount++;
            } else {
                $failedCount++;
            }
        }

        return back()->with(
            'success',
            "Resend selesai. Berhasil: {$sentCount}, Gagal: {$failedCount}, SENT dilewati: {$skippedSentCount}."
        );
    }

    /**
     * Menghapus log yang dipilih.
     */
    public function delete(Request $request)
    {
        $validated = $request->validate([
            'ids' => [
                'required',
                'array',
                'min:1',
            ],

            'ids.*' => [
                'integer',
            ],
        ]);

        $ids = collect($validated['ids'])
            ->filter(
                fn ($id) => is_numeric($id)
            )
            ->map(
                fn ($id) => (int) $id
            )
            ->unique()
            ->values()
            ->all();

        $query = WhatsAppLog::query()
            ->whereIn('id', $ids);

        $this->applyTenantFilter($query);

        $deletedCount = $query->delete();

        if ($deletedCount === 0) {
            return back()->with(
                'error',
                'No accessible WhatsApp logs were deleted.'
            );
        }

        return back()->with(
            'success',
            "{$deletedCount} WhatsApp log(s) deleted successfully."
        );
    }

    /**
     * Proxy status WhatsApp Gateway melalui Laravel.
     */
    public function gatewayStatus(): JsonResponse
{
    $accountId = $this->currentAccountId();

    try {
        $response = Http::timeout(10)
            ->acceptJson()
            ->get(
                $this->whatsAppGatewayBaseUrl()
                . '/status/'
                . $accountId
            );

        if (!$response->successful()) {
            return response()->json([
                'connected' => false,

                'device' => [
                    'jid' => null,
                    'name' => null,
                ],

                'error' =>
                    'WhatsApp Gateway returned HTTP '
                    . $response->status(),
            ], 502);
        }

        return response()->json(
            $response->json()
        );
    } catch (Throwable $exception) {
        report($exception);

        return response()->json([
            'connected' => false,

            'device' => [
                'jid' => null,
                'name' => null,
            ],

            'error' =>
                'WhatsApp Gateway tidak dapat dihubungi.',
        ], 502);
    }
}
    /**
     * Proxy QR WhatsApp Gateway melalui Laravel.
     */
    public function gatewayQr(): JsonResponse
{
    $accountId = $this->currentAccountId();

    try {
        $response = Http::timeout(10)
            ->acceptJson()
            ->get(
                $this->whatsAppGatewayBaseUrl()
                . '/qr/'
                . $accountId
            );

        if (!$response->successful()) {
            return response()->json([
                'qr' => null,

                'error' =>
                    'WhatsApp Gateway returned HTTP '
                    . $response->status(),
            ], 502);
        }

        return response()->json(
            $response->json()
        );
    } catch (Throwable $exception) {
        report($exception);

        return response()->json([
            'qr' => null,

            'error' =>
                'QR WhatsApp tidak dapat diambil.',
        ], 502);
    }
}

    /**
     * Proxy disconnect WhatsApp Gateway melalui Laravel.
     */
    public function gatewayDisconnect(): JsonResponse
{
    $accountId = $this->currentAccountId();

    try {
        $response = Http::timeout(15)
            ->acceptJson()
            ->post(
                $this->whatsAppGatewayBaseUrl()
                . '/disconnect/'
                . $accountId
            );

        if (!$response->successful()) {
            return response()->json([
                'success' => false,

                'error' =>
                    'WhatsApp Gateway returned HTTP '
                    . $response->status(),
            ], 502);
        }

        return response()->json([
            'success' => true,
            'data' => $response->json(),
        ]);
    } catch (Throwable $exception) {
        report($exception);

        return response()->json([
            'success' => false,

            'error' =>
                'WhatsApp Gateway tidak dapat dihubungi.',
        ], 502);
    }
}
    /**
     * Filter query berdasarkan tenant.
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
     * Base URL WhatsApp Gateway.
     */
    private function whatsAppGatewayBaseUrl(): string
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
     * Endpoint pengiriman pesan WhatsApp.
     */
    private function whatsAppEndpoint(
    ?int $accountId = null
): string {
    $accountId ??= $this->currentAccountId();

    return $this->whatsAppGatewayBaseUrl()
        . '/send-message/'
        . $accountId;
}


    private function currentAccountId(): int
    {
    $accountId = auth()->user()?->account_id;

    abort_if(
        !$accountId,
        403,
        'Tenant account tidak ditemukan.'
    );

    return (int) $accountId;
    }
}