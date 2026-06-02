<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_services', function (Blueprint $table) {

            $table->id();

            $table->foreignId('customer_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('service_type')
                ->default('PPPOE');

            $table->string('service_name')
                ->nullable();

            $table->string('username')
                ->unique();

            $table->string('password');

            $table->string('package_name');

            $table->decimal('price', 12, 2)
                ->default(0);

            $table->string('router_name')
                ->nullable();

            $table->string('nas_ip')
                ->nullable();

            $table->string('ip_address')
                ->nullable();

            $table->string('mac_address')
                ->nullable();

            $table->enum('billing_type', [
                'PREPAID',
                'POSTPAID'
            ])->default('POSTPAID');

            $table->enum('billing_mode', [
                'FIXED',
                'PRORATE'
            ])->default('FIXED');

            $table->date('activation_date')
                ->nullable();

            $table->date('expired_date')
                ->nullable();

            $table->date('next_invoice_date')
                ->nullable();

            $table->enum('status', [
                'ACTIVE',
                'SUSPENDED',
                'TERMINATED'
            ])->default('ACTIVE');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_services');
    }
};