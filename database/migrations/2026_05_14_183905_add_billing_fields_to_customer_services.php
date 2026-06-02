<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_services', function (Blueprint $table) {

            $table->decimal('vat_percent', 5, 2)
                ->default(0);

            $table->decimal('discount_amount', 15, 2)
                ->default(0);

            $table->enum('billing_period', [
                'FIXED',
                'RECYCLE'
            ])->default('FIXED');

            $table->unsignedBigInteger('referral_id')
                ->nullable();

            $table->boolean('generate_invoice')
                ->default(true);

            $table->enum('invoice_status', [
                'PAID',
                'UNPAID'
            ])->default('UNPAID');

        });
    }

    public function down(): void
    {
        Schema::table('customer_services', function (Blueprint $table) {

            $table->dropColumn([

                'vat_percent',

                'discount_amount',

                'billing_period',

                'referral_id',

                'generate_invoice',

                'invoice_status'

            ]);
        });
    }
};