<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {

            $table->id();

            $table->string('customer_code')
                ->unique();

            $table->string('full_name');

            $table->string('email')
                ->nullable();

            $table->string('phone')
                ->nullable();

            $table->string('id_card_number')
                ->nullable();

            $table->text('address')
                ->nullable();

            $table->decimal('latitude', 10, 7)
                ->nullable();

            $table->decimal('longitude', 10, 7)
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
        Schema::dropIfExists('customers');
    }
};