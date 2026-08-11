<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'tenant_payment_gateways',
            function (Blueprint $table): void {
                $table->id();

                $table
                    ->foreignId('account_id')
                    ->constrained('accounts')
                    ->cascadeOnDelete();

                $table->string(
                    'provider',
                    50
                );

                $table->string(
                    'name',
                    100
                );

                $table->string(
                    'environment',
                    20
                )->default('SANDBOX');

                $table->string(
                    'status',
                    20
                )->default('INACTIVE');

                $table->boolean(
                    'is_default'
                )->default(false);

                $table->string(
                    'merchant_code',
                    150
                )->nullable();

                $table->text(
                    'api_key'
                )->nullable();

                $table->text(
                    'private_key'
                )->nullable();

                $table->text(
                    'callback_token'
                )->nullable();

                $table->string(
                    'callback_url',
                    500
                )->nullable();

                $table->string(
                    'return_url',
                    500
                )->nullable();

                $table->json(
                    'allowed_callback_ips'
                )->nullable();

                $table->json(
                    'config'
                )->nullable();

                $table->timestamp(
                    'last_tested_at'
                )->nullable();

                $table->text(
                    'last_test_message'
                )->nullable();

                $table->timestamps();

                $table->unique(
                    [
                        'account_id',
                        'provider',
                        'environment',
                    ],
                    'tenant_gateway_provider_environment_unique'
                );

                $table->index(
                    [
                        'account_id',
                        'status',
                        'is_default',
                    ],
                    'tenant_gateway_account_status_default_index'
                );
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'tenant_payment_gateways'
        );
    }
};