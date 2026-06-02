<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'billing_settings',
            function (Blueprint $table) {

                $table->id();

                $table->integer('due_date')
                    ->default(20);

                $table->integer('minimum_generate_day')
                    ->default(7);

                $table->integer('suspend_deadline')
                    ->default(1);

                $table->integer('reminder_invoice_day')
                    ->default(1);

                $table->boolean('auto_suspend')
                    ->default(true);

                $table->boolean('auto_unsuspend')
                    ->default(true);

                $table->boolean('wa_notification')
                    ->default(true);

                $table->string('billing_mode')
                    ->default('FIXED');

                $table->timestamps();

            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'billing_settings'
        );
    }
};