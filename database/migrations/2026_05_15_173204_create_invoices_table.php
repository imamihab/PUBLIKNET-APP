<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('customer_id');

            $table->unsignedBigInteger('service_id');

            $table->string('invoice_number')->unique();

            $table->string('period');

            $table->decimal(
                'amount',
                12,
                2
            )->default(0);

            $table->date('due_date');

            $table->timestamp('paid_at')
                ->nullable();

            $table->enum(
                'status',
                [
                    'UNPAID',
                    'PAID',
                    'OVERDUE',
                    'CANCELLED'
                ]
            )->default('UNPAID');

            $table->string('payment_method')
                ->nullable();

            $table->string('gateway_name')
                ->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};