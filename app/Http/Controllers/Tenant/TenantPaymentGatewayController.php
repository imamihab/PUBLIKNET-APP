<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\TenantPaymentGateway;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class TenantPaymentGatewayController extends Controller
{
    public function index(): View
    {
        $accountId = $this->accountId();

        $paymentGateways =
            TenantPaymentGateway::query()
                ->forAccount($accountId)
                ->orderByDesc('is_default')
                ->orderBy('name')
                ->get();

        return view(
            'tenant.payment-gateways.index',
            compact('paymentGateways')
        );
    }

    public function create(): View
    {
        $this->accountId();

        return view(
            'tenant.payment-gateways.create'
        );
    }

    public function store(
        Request $request
    ): RedirectResponse {
        $accountId = $this->accountId();

        $validated = $this->validateGateway(
            $request,
            $accountId
        );

        DB::transaction(
            function () use (
                $validated,
                $accountId
            ): void {
                if ($validated['is_default']) {
                    TenantPaymentGateway::query()
                        ->forAccount($accountId)
                        ->update([
                            'is_default' => false,
                        ]);
                }

                $validated['account_id'] =
                    $accountId;

                TenantPaymentGateway::query()
                    ->create($validated);
            }
        );

        return redirect()
            ->route(
                'tenant.payment-gateways.index'
            )
            ->with(
                'success',
                'Payment gateway tenant berhasil ditambahkan.'
            );
    }

    public function edit(
        TenantPaymentGateway $tenantPaymentGateway
    ): View {
        $this->ensureOwnership(
            $tenantPaymentGateway
        );

        return view(
            'tenant.payment-gateways.edit',
            compact('tenantPaymentGateway')
        );
    }

    public function update(
        Request $request,
        TenantPaymentGateway $tenantPaymentGateway
    ): RedirectResponse {
        $accountId =
            $this->ensureOwnership(
                $tenantPaymentGateway
            );

        $validated = $this->validateGateway(
            $request,
            $accountId,
            $tenantPaymentGateway
        );

        foreach ([
            'api_key',
            'private_key',
            'callback_token',
        ] as $credentialField) {
            if (
                !isset($validated[$credentialField])
                ||
                $validated[$credentialField] === null
                ||
                $validated[$credentialField] === ''
            ) {
                unset(
                    $validated[$credentialField]
                );
            }
        }

        DB::transaction(
            function () use (
                $validated,
                $accountId,
                $tenantPaymentGateway
            ): void {
                if (
                    $validated['is_default']
                    ?? false
                ) {
                    TenantPaymentGateway::query()
                        ->forAccount($accountId)
                        ->whereKeyNot(
                            $tenantPaymentGateway->id
                        )
                        ->update([
                            'is_default' => false,
                        ]);
                }

                $tenantPaymentGateway->update(
                    $validated
                );
            }
        );

        return redirect()
            ->route(
                'tenant.payment-gateways.index'
            )
            ->with(
                'success',
                'Payment gateway tenant berhasil diperbarui.'
            );
    }

    public function testConnection(
        TenantPaymentGateway $tenantPaymentGateway
    ): RedirectResponse {
        $this->ensureOwnership(
            $tenantPaymentGateway
        );

        $apiUrl =
            $tenantPaymentGateway->config['api_url']
            ?? null;

        if (!$apiUrl) {
            return $this->saveTestResult(
                $tenantPaymentGateway,
                false,
                'Gagal: API URL belum dikonfigurasi.'
            );
        }

        if (!$tenantPaymentGateway->api_key) {
            return $this->saveTestResult(
                $tenantPaymentGateway,
                false,
                'Gagal: API Key belum dikonfigurasi.'
            );
        }

        try {
            $response = Http::timeout(20)
                ->connectTimeout(10)
                ->acceptJson()
                ->withToken(
                    $tenantPaymentGateway->api_key
                )
                ->get($apiUrl);

            $responseData =
                $response->json();

            $success =
                $response->successful()
                &&
                is_array($responseData)
                &&
                ($responseData['success'] ?? false)
                    === true;

            if ($success) {
                $channelCount =
                    is_array(
                        $responseData['data']
                        ?? null
                    )
                        ? count(
                            $responseData['data']
                        )
                        : 0;

                return $this->saveTestResult(
                    $tenantPaymentGateway,
                    true,
                    'Koneksi Tripay berhasil. '
                    . $channelCount
                    . ' channel pembayaran ditemukan.'
                );
            }

            $providerMessage =
                $responseData['message']
                ?? $responseData['error']
                ?? 'Respons API tidak valid.';

            return $this->saveTestResult(
                $tenantPaymentGateway,
                false,
                'Koneksi Tripay gagal. HTTP '
                . $response->status()
                . ': '
                . $providerMessage
            );
        } catch (Throwable $exception) {
            report($exception);

            return $this->saveTestResult(
                $tenantPaymentGateway,
                false,
                'Gagal terhubung ke Tripay: '
                . $exception->getMessage()
            );
        }
    }

    public function destroy(
        TenantPaymentGateway $tenantPaymentGateway
    ): RedirectResponse {
        $this->ensureOwnership(
            $tenantPaymentGateway
        );

        if ($tenantPaymentGateway->is_default) {
            return back()->with(
                'error',
                'Default payment gateway tidak dapat dihapus.'
            );
        }

        $tenantPaymentGateway->delete();

        return redirect()
            ->route(
                'tenant.payment-gateways.index'
            )
            ->with(
                'success',
                'Payment gateway tenant berhasil dihapus.'
            );
    }

    private function validateGateway(
        Request $request,
        int $accountId,
        ?TenantPaymentGateway $tenantPaymentGateway = null
    ): array {
        $validated = $request->validate([
            'provider' => [
                        'required',
                        'string',

                        Rule::in([
                            'TRIPAY',
                            'XENDIT',
                            'MIDTRANS',
                        ]),

                        Rule::unique(
                            'tenant_payment_gateways',
                            'provider'
                        )
                            ->where(
                                fn ($query) =>
                                    $query
                                        ->where(
                                            'account_id',
                                            $accountId
                                        )
                                        ->where(
                                            'environment',
                                            $request->input(
                                                'environment'
                                            )
                                        )
                            )
                            ->ignore(
                                $tenantPaymentGateway?->id
                            ),
                    ],

            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'environment' => [
                'required',
                Rule::in([
                    'SANDBOX',
                    'PRODUCTION',
                ]),
            ],

            'status' => [
                'required',
                Rule::in([
                    'ACTIVE',
                    'INACTIVE',
                ]),
            ],

            'is_default' => [
                'nullable',
                'boolean',
            ],

            'merchant_code' => [
                'nullable',
                'string',
                'max:150',
            ],

            'api_key' => [
                'nullable',
                'string',
            ],

            'private_key' => [
                'nullable',
                'string',
            ],

            'callback_token' => [
                'nullable',
                'string',
            ],

            'callback_url' => [
                'nullable',
                'url',
                'max:500',
            ],

            'return_url' => [
                'nullable',
                'url',
                'max:500',
            ],

            'allowed_callback_ips' => [
                'nullable',
                'string',
            ],

            'api_url' => [
                'nullable',
                'url',
                'max:500',
            ],

            'payment_expired_minutes' => [
                'nullable',
                'integer',
                'min:5',
                'max:10080',
            ],
        ]);

        $validated['provider'] =
            strtoupper(
                trim(
                    $validated['provider']
                )
            );

        $validated['is_default'] =
            $request->boolean(
                'is_default'
            );

        $validated['allowed_callback_ips'] =
            collect(
                preg_split(
                    '/[\r\n,]+/',
                    (string) (
                        $validated[
                            'allowed_callback_ips'
                        ]
                        ?? ''
                    )
                )
            )
                ->map(
                    fn ($ip) => trim($ip)
                )
                ->filter()
                ->unique()
                ->values()
                ->all();

        $validated['config'] = [
            'api_url' =>
                $validated['api_url']
                ?? null,

            'payment_expired_minutes' =>
                isset(
                    $validated[
                        'payment_expired_minutes'
                    ]
                )
                    ? (int) $validated[
                        'payment_expired_minutes'
                    ]
                    : 60,
        ];

        unset(
            $validated['api_url'],
            $validated[
                'payment_expired_minutes'
            ]
        );

        return $validated;
    }

    private function accountId(): int
    {
        $user = auth()->user();

        if (
            !$user
            ||
            !$user->account_id
            ||
            !in_array(
                $user->role,
                [
                    'ADMIN',
                    'SUPER_ADMIN',
                ],
                true
            )
        ) {
            abort(403);
        }

        /*
         * Modul ini ditujukan untuk tenant.
         * SUPER_ADMIN tanpa account_id tetap ditolak.
         */
        return (int) $user->account_id;
    }

    private function ensureOwnership(
        TenantPaymentGateway $tenantPaymentGateway
    ): int {
        $accountId =
            $this->accountId();

        if (
            !$tenantPaymentGateway
                ->belongsToAccount(
                    $accountId
                )
        ) {
            abort(404);
        }

        return $accountId;
    }

    private function saveTestResult(
        TenantPaymentGateway $tenantPaymentGateway,
        bool $success,
        string $message
    ): RedirectResponse {
        $tenantPaymentGateway->update([
            'last_tested_at' =>
                now(),

            'last_test_message' =>
                $message,
        ]);

        return back()->with(
            $success
                ? 'success'
                : 'error',
            $message
        );
    }
}