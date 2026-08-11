<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'customer_payment_transactions',
            function (Blueprint $table): void {
                $table->id();

                $table
                    ->foreignId('account_id')
                    ->constrained('accounts')
                    ->cascadeOnDelete();

                $table
                    ->foreignId('invoice_id')
                    ->constrained('invoices')
                    ->cascadeOnDelete();

                $table
                    ->foreignId('customer_id')
                    ->nullable()
                    ->constrained('customers')
                    ->nullOnDelete();

                $table
                    ->foreignId('tenant_payment_gateway_id')
                    ->nullable()
                    ->constrained('tenant_payment_gateways')
                    ->nullOnDelete();

                $table->string(
                    'provider',
                    50
                );

                $table->string(
                    'environment',
                    20
                );

                $table->string(
                    'merchant_reference',
                    150
                )->unique();

                $table->string(
                    'provider_reference',
                    200
                )->nullable();

                $table->string(
                    'payment_method',
                    100
                )->nullable();

                $table->string(
                    'payment_method_name',
                    150
                )->nullable();

                $table->string(
                    'status',
                    30
                )->default('PENDING');

                $table->decimal(
                    'amount',
                    18,
                    2
                );

                $table->decimal(
                    'fee_amount',
                    18,
                    2
                )->default(0);

                $table->decimal(
                    'total_amount',
                    18,
                    2
                );

                $table->text(
                    'checkout_url'
                )->nullable();

                $table->text(
                    'pay_code'
                )->nullable();

                $table->text(
                    'qr_string'
                )->nullable();

                $table->text(
                    'qr_url'
                )->nullable();

                $table->timestamp(
                    'expired_at'
                )->nullable();

                $table->timestamp(
                    'paid_at'
                )->nullable();

                $table->timestamp(
                    'cancelled_at'
                )->nullable();

                $table->json(
                    'request_payload'
                )->nullable();

                $table->json(
                    'response_payload'
                )->nullable();

                $table->json(
                    'callback_payload'
                )->nullable();

                $table->text(
                    'last_message'
                )->nullable();

                $table->timestamps();

                $table->index(
                    [
                        'account_id',
                        'invoice_id',
                        'status',
                    ],
                    'customer_payment_account_invoice_status_index'
                );

                $table->index(
                    [
                        'provider',
                        'provider_reference',
                    ],
                    'customer_payment_provider_reference_index'
                );
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'customer_payment_transactions'
        );
    }
};