<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'subscription_invoices',
            function (Blueprint $table) {
                $table->id();

                $table
                    ->foreignId('account_id')
                    ->constrained('accounts')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();

                $table
                    ->foreignId(
                        'tenant_subscription_id'
                    )
                    ->constrained(
                        'tenant_subscriptions'
                    )
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();

                $table
                    ->string(
                        'invoice_number',
                        100
                    )
                    ->unique();

                $table
                    ->date('period_start');

                $table
                    ->date('period_end');

                $table
                    ->decimal(
                        'subtotal',
                        15,
                        2
                    )
                    ->default(0);

                $table
                    ->decimal(
                        'discount',
                        15,
                        2
                    )
                    ->default(0);

                $table
                    ->decimal(
                        'tax',
                        15,
                        2
                    )
                    ->default(0);

                $table
                    ->decimal(
                        'amount',
                        15,
                        2
                    )
                    ->default(0);

                $table
                    ->date('due_date');

                /*
                 * UNPAID
                 * PENDING
                 * PAID
                 * OVERDUE
                 * CANCELLED
                 * FAILED
                 */
                $table
                    ->string(
                        'status',
                        30
                    )
                    ->default('UNPAID');

                $table
                    ->timestamp('paid_at')
                    ->nullable();

                $table
                    ->string(
                        'payment_method',
                        50
                    )
                    ->nullable();

                $table
                    ->string(
                        'gateway_name',
                        100
                    )
                    ->nullable();

                $table
                    ->string(
                        'payment_reference',
                        255
                    )
                    ->nullable();

                $table
                    ->text('payment_url')
                    ->nullable();

                $table
                    ->timestamp(
                        'payment_url_expires_at'
                    )
                    ->nullable();

                $table
                    ->json('gateway_response')
                    ->nullable();

                $table
                    ->text('notes')
                    ->nullable();

                $table->timestamps();

                $table->index([
                    'account_id',
                    'status',
                ]);

                $table->index([
                    'tenant_subscription_id',
                    'status',
                ]);

                $table->index('due_date');
                $table->index('paid_at');
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'subscription_invoices'
        );
    }
};