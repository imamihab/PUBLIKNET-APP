<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'tenant_subscriptions',
            function (Blueprint $table) {
                $table->id();

                $table
                    ->foreignId('account_id')
                    ->constrained('accounts')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();

                $table
                    ->foreignId(
                        'subscription_plan_id'
                    )
                    ->constrained(
                        'subscription_plans'
                    )
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();

                /*
                 * TRIAL
                 * ACTIVE
                 * OVERDUE
                 * EXPIRED
                 * SUSPENDED
                 * CANCELLED
                 */
                $table
                    ->string(
                        'status',
                        30
                    )
                    ->default('TRIAL');

                $table
                    ->timestamp('started_at')
                    ->nullable();

                $table
                    ->timestamp('expires_at')
                    ->nullable();

                $table
                    ->timestamp('trial_ends_at')
                    ->nullable();

                $table
                    ->timestamp('cancelled_at')
                    ->nullable();

                $table
                    ->boolean('auto_renew')
                    ->default(false);

                /*
                 * Menyimpan harga saat subscription dibuat.
                 *
                 * Jika harga paket berubah, subscription lama
                 * masih memiliki harga kontraknya sendiri.
                 */
                $table
                    ->decimal(
                        'price',
                        15,
                        2
                    )
                    ->default(0);

                $table
                    ->unsignedInteger(
                        'max_customers'
                    )
                    ->nullable();

                $table
                    ->unsignedInteger(
                        'max_users'
                    )
                    ->nullable();

                $table
                    ->text('notes')
                    ->nullable();

                $table->timestamps();

                $table->index([
                    'account_id',
                    'status',
                ]);

                $table->index('expires_at');
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'tenant_subscriptions'
        );
    }
};