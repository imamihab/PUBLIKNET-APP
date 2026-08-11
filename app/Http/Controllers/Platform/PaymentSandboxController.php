<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Services\Payments\PaymentGatewayFactory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class PaymentSandboxController extends Controller
{
    public function __construct(
        protected PaymentGatewayFactory $gatewayFactory
    ) {
    }

    /**
     * Menampilkan form uji pembayaran.
     */
    public function create(): View|RedirectResponse
    {
        $this->ensureSuperAdmin();

        try {
            $gatewayModel =
                $this->gatewayFactory->defaultModel();

            $gateway =
                $this->gatewayFactory->make(
                    $gatewayModel
                );

            $channels =
                $gateway->getPaymentChannels();

            return view(
                'platform.payment-sandbox.create',
                compact(
                    'gatewayModel',
                    'channels'
                )
            );
        } catch (Throwable $exception) {
            return redirect()
                ->route(
                    'platform.payment-gateways.index'
                )
                ->with(
                    'error',
                    $exception->getMessage()
                );
        }
    }

    /**
     * Membuat transaksi sandbox dan mengarahkan
     * pengguna ke halaman checkout provider.
     */
    public function store(
        Request $request
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'method' => [
                'required',
                'string',
                'max:50',
            ],

            'amount' => [
                'required',
                'integer',
                'min:1000',
                'max:100000000',
            ],

            'customer_name' => [
                'required',
                'string',
                'max:100',
            ],

            'customer_email' => [
                'required',
                'email',
                'max:150',
            ],

            'customer_phone' => [
                'required',
                'string',
                'max:30',
            ],
        ]);

        try {
            $gatewayModel =
                $this->gatewayFactory->defaultModel();

            if (
                strtoupper($gatewayModel->provider)
                !== 'TRIPAY'
            ) {
                throw new RuntimeException(
                    'Pengujian checkout saat ini hanya tersedia untuk Tripay.'
                );
            }

            $gateway =
                $this->gatewayFactory->make(
                    $gatewayModel
                );

            /*
             * Reference unik milik aplikasi.
             */
            $merchantReference =
                'TEST-'
                . now()->format('YmdHis')
                . '-'
                . strtoupper(
                    str()->random(6)
                );

            $amount =
                (int) $validated['amount'];

            $expiredMinutes =
                (int) (
                    $gatewayModel
                        ->config['payment_expired_minutes']
                    ?? 1440
                );

            $expiredTime =
                now()
                    ->addMinutes($expiredMinutes)
                    ->timestamp;

            $transaction =
                $gateway->createTransaction([
                    'method' =>
                        $validated['method'],

                    'merchant_ref' =>
                        $merchantReference,

                    'amount' =>
                        $amount,

                    'customer_name' =>
                        $validated['customer_name'],

                    'customer_email' =>
                        $validated['customer_email'],

                    'customer_phone' =>
                        $validated['customer_phone'],

                    'order_items' => [
                        [
                            'sku' =>
                                'SANDBOX-TEST',

                            'name' =>
                                'PublikNet Sandbox Payment Test',

                            'price' =>
                                $amount,

                            'quantity' =>
                                1,

                            'product_url' =>
                                url('/'),

                            'image_url' =>
                                asset('logo.png'),
                        ],
                    ],

                    'return_url' =>
                        $gatewayModel->return_url
                        ?: route(
                            'platform.payment-sandbox.create'
                        ),

                    'expired_time' =>
                        $expiredTime,
                ]);

            $checkoutUrl =
                $transaction['checkout_url']
                ?? null;

            if (!$checkoutUrl) {
                throw new RuntimeException(
                    'Tripay tidak mengembalikan checkout URL.'
                );
            }

            /*
             * Redirect ke halaman pembayaran Tripay.
             */
            return redirect()->away(
                $checkoutUrl
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with(
                    'error',
                    $exception->getMessage()
                );
        }
    }

    /**
     * Membatasi halaman hanya untuk SUPER_ADMIN.
     */
    protected function ensureSuperAdmin(): void
    {
        abort_unless(
            auth()->check()
            && auth()->user()->role === 'SUPER_ADMIN',
            403
        );
    }
}