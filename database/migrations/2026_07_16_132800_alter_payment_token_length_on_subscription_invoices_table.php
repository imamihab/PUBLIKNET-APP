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
                    ->string('payment_token', 24)
                    ->nullable()
                    ->change();
            }
        );
    }

    public function down(): void
    {
        Schema::table(
            'subscription_invoices',
            function (Blueprint $table): void {
                $table
                    ->string('payment_token', 64)
                    ->nullable()
                    ->change();
            }
        );
    }
};