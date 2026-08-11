<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'payment_transactions',
            function (Blueprint $table) {
                $table->id();

                /*
                 * Invoice subscription yang dibayar.
                 */
                $table
                    ->foreignId('subscription_invoice_id')
                    ->nullable()
                    ->constrained('subscription_invoices')
                    ->nullOnDelete();

                /*
                 * Payment gateway yang digunakan.
                 */
                $table
                    ->foreignId('payment_gateway_id')
                    ->constrained('payment_gateways')
                    ->restrictOnDelete();

                /*
                 * Identitas tenant.
                 */
                $table
                    ->foreignId('account_id')
                    ->nullable()
                    ->constrained('accounts')
                    ->nullOnDelete();

                /*
                 * Provider dan environment disimpan sebagai snapshot.
                 */
                $table->string(
                    'provider',
                    50
                );

                $table->string(
                    'environment',
                    20
                );

                /*
                 * Reference internal PublikNet.
                 *
                 * Contoh:
                 * SUBINV-000001
                 */
                $table
                    ->string('merchant_reference')
                    ->unique();

                /*
                 * Reference yang diberikan provider.
                 */
                $table
                    ->string('provider_reference')
                    ->nullable()
                    ->index();

                /*
                 * Metode pembayaran.
                 *
                 * Contoh:
                 * BRIVA, QRIS, ALFAMART.
                 */
                $table
                    ->string('payment_method', 100)
                    ->nullable();

                $table
                    ->string('payment_method_name', 150)
                    ->nullable();

                /*
                 * Status transaksi pada sistem.
                 */
                $table
                    ->string('status', 30)
                    ->default('PENDING')
                    ->index();

                /*
                 * Nominal invoice dan biaya provider.
                 */
                $table
                    ->decimal('amount', 15, 2)
                    ->default(0);

                $table
                    ->decimal('fee_amount', 15, 2)
                    ->default(0);

                $table
                    ->decimal('total_amount', 15, 2)
                    ->default(0);

                /*
                 * URL checkout dari provider.
                 */
                $table
                    ->text('checkout_url')
                    ->nullable();

                /*
                 * Nomor pembayaran seperti Virtual Account.
                 */
                $table
                    ->string('pay_code', 255)
                    ->nullable();

                /*
                 * QR string atau QR URL.
                 */
                $table
                    ->text('qr_string')
                    ->nullable();

                $table
                    ->text('qr_url')
                    ->nullable();

                /*
                 * Waktu transaksi.
                 */
                $table
                    ->timestamp('expired_at')
                    ->nullable();

                $table
                    ->timestamp('paid_at')
                    ->nullable();

                $table
                    ->timestamp('cancelled_at')
                    ->nullable();

                /*
                 * Data mentah provider untuk audit dan debugging.
                 */
                $table
                    ->json('request_payload')
                    ->nullable();

                $table
                    ->json('response_payload')
                    ->nullable();

                $table
                    ->json('callback_payload')
                    ->nullable();

                /*
                 * Pesan terakhir dari provider atau sistem.
                 */
                $table
                    ->text('last_message')
                    ->nullable();

                $table->timestamps();

                /*
                 * Satu invoice dapat memiliki beberapa percobaan pembayaran,
                 * tetapi pencarian berdasarkan invoice dan status harus cepat.
                 */
                $table->index([
                    'subscription_invoice_id',
                    'status',
                ]);

                $table->index([
                    'account_id',
                    'status',
                ]);
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'payment_transactions'
        );
    }
};