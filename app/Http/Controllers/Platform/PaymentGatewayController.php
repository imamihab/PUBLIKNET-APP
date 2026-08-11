<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Facades\Http;

class PaymentGatewayController extends Controller
{
    public function index(): View
    {
        $this->ensureSuperAdmin();

        $paymentGateways =
            PaymentGateway::query()
                ->orderByDesc('is_default')
                ->orderBy('name')
                ->get();

        return view(
            'platform.payment-gateways.index',
            compact('paymentGateways')
        );
    }

    public function create(): View
    {
        $this->ensureSuperAdmin();

        return view(
            'platform.payment-gateways.create'
        );
    }

    public function store(
        Request $request
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        $validated = $this->validateGateway(
            $request
        );

        DB::transaction(
            function () use ($validated): void {
                if ($validated['is_default']) {
                    PaymentGateway::query()
                        ->update([
                            'is_default' => false,
                        ]);
                }

                PaymentGateway::create(
                    $validated
                );
            }
        );

        return redirect()
            ->route(
                'platform.payment-gateways.index'
            )
            ->with(
                'success',
                'Payment gateway berhasil ditambahkan.'
            );
    }

    public function edit(
        PaymentGateway $paymentGateway
    ): View {
        $this->ensureSuperAdmin();

        return view(
            'platform.payment-gateways.edit',
            compact('paymentGateway')
        );
    }

    public function update(
        Request $request,
        PaymentGateway $paymentGateway
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        $validated = $this->validateGateway(
            $request,
            $paymentGateway
        );

        /*
         * Credential kosong saat edit berarti:
         * pertahankan nilai credential sebelumnya.
         */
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
                $paymentGateway,
                $validated
            ): void {
                if (
                    $validated['is_default']
                    ?? false
                ) {
                    PaymentGateway::query()
                        ->whereKeyNot(
                            $paymentGateway->id
                        )
                        ->update([
                            'is_default' => false,
                        ]);
                }

                $paymentGateway->update(
                    $validated
                );
            }
        );

        return redirect()
            ->route(
                'platform.payment-gateways.index'
            )
            ->with(
                'success',
                'Payment gateway berhasil diperbarui.'
            );
    }

    public function testConnection(
    PaymentGateway $paymentGateway
): RedirectResponse {
    $this->ensureSuperAdmin();

    $apiUrl =
        $paymentGateway->config['api_url']
        ?? null;

    if (!$apiUrl) {
        $message = 'Gagal: API URL belum dikonfigurasi.';

        $paymentGateway->update([
            'last_tested_at' => now(),
            'last_test_message' => $message,
        ]);

        return back()->with('error', $message);
    }

    if (!$paymentGateway->api_key) {
        $message = 'Gagal: API Key belum dikonfigurasi.';

        $paymentGateway->update([
            'last_tested_at' => now(),
            'last_test_message' => $message,
        ]);

        return back()->with('error', $message);
    }

    try {
        $response = Http::timeout(20)
            ->connectTimeout(10)
            ->acceptJson()
            ->withToken($paymentGateway->api_key)
            ->get($apiUrl);

        $responseData = $response->json();

        $success =
            $response->successful()
            && is_array($responseData)
            && ($responseData['success'] ?? false) === true;

        if ($success) {
            $channelCount =
                is_array($responseData['data'] ?? null)
                    ? count($responseData['data'])
                    : 0;

            $message =
                'Koneksi Tripay berhasil. '
                . $channelCount
                . ' channel pembayaran ditemukan.';

            $paymentGateway->update([
                'last_tested_at' => now(),
                'last_test_message' => $message,
            ]);

            return back()->with('success', $message);
        }

        $providerMessage =
            $responseData['message']
            ?? $responseData['error']
            ?? 'Respons API tidak valid.';

        $message =
            'Koneksi Tripay gagal. HTTP '
            . $response->status()
            . ': '
            . $providerMessage;

        $paymentGateway->update([
            'last_tested_at' => now(),
            'last_test_message' => $message,
        ]);

        return back()->with('error', $message);
    } catch (\Throwable $exception) {
        $message =
            'Gagal terhubung ke Tripay: '
            . $exception->getMessage();

        $paymentGateway->update([
            'last_tested_at' => now(),
            'last_test_message' => $message,
        ]);

        return back()->with('error', $message);
    }
    }
    public function destroy(
        PaymentGateway $paymentGateway
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        if ($paymentGateway->is_default) {
            return back()->with(
                'error',
                'Default payment gateway tidak dapat dihapus.'
            );
        }

        $paymentGateway->delete();

        return redirect()
            ->route(
                'platform.payment-gateways.index'
            )
            ->with(
                'success',
                'Payment gateway berhasil dihapus.'
            );
    }

    private function validateGateway(
        Request $request,
        ?PaymentGateway $paymentGateway = null
    ): array {
        $validated = $request->validate([
            'provider' => [
                'required',
                'string',
                'max:50',

                Rule::unique(
                    'payment_gateways'
                )->where(
                    fn ($query) =>
                        $query->where(
                            'environment',
                            $request->input(
                                'environment'
                            )
                        )
                )->ignore(
                    $paymentGateway?->id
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
            $validated['payment_expired_minutes']
        );

        return $validated;
    }

    private function ensureSuperAdmin(): void
    {
        $user = auth()->user();

        if (
            !$user
            ||
            $user->role !== 'SUPER_ADMIN'
        ) {
            abort(403);
        }
    }
}