<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table(
            'subscription_invoices',
            function (Blueprint $table): void {
                $table
                    ->string('payment_token', 64)
                    ->nullable()
                    ->unique()
                    ->after('invoice_number');
            }
        );
    }

    public function down(): void
    {
        Schema::table(
            'subscription_invoices',
            function (Blueprint $table): void {
                $table->dropUnique([
                    'payment_token',
                ]);

                $table->dropColumn(
                    'payment_token'
                );
            }
        );
    }
};