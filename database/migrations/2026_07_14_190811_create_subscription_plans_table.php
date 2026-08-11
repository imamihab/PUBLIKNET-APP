<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'subscription_plans',
            function (Blueprint $table) {
                $table->id();

                $table
                    ->string('name', 100);

                $table
                    ->string('code', 50)
                    ->unique();

                $table
                    ->text('description')
                    ->nullable();

                $table
                    ->decimal(
                        'price',
                        15,
                        2
                    )
                    ->default(0);

                /*
                 * MONTHLY
                 * QUARTERLY
                 * SEMIANNUAL
                 * YEARLY
                 */
                $table
                    ->string(
                        'billing_cycle',
                        30
                    )
                    ->default('MONTHLY');

                /*
                 * Lama periode dalam bulan.
                 *
                 * MONTHLY      = 1
                 * QUARTERLY    = 3
                 * SEMIANNUAL   = 6
                 * YEARLY       = 12
                 */
                $table
                    ->unsignedInteger(
                        'duration_months'
                    )
                    ->default(1);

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
                    ->json('features')
                    ->nullable();

                /*
                 * ACTIVE
                 * INACTIVE
                 */
                $table
                    ->string(
                        'status',
                        20
                    )
                    ->default('ACTIVE');

                $table
                    ->boolean('is_featured')
                    ->default(false);

                $table
                    ->unsignedInteger(
                        'sort_order'
                    )
                    ->default(0);

                $table->timestamps();

                $table->index('status');
                $table->index('sort_order');
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'subscription_plans'
        );
    }
};