<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'whatsapp_logs',
            function (Blueprint $table) {

                $table->id();

                $table->string(
                    'customer_name'
                )->nullable();

                $table->string(
                    'phone_number'
                );

                $table->longText(
                    'message'
                );

                $table->enum(
                    'status',
                    [
                        'SENT',
                        'FAILED'
                    ]
                )->default('SENT');

                $table->string(
                    'reference'
                )->nullable();

                $table->timestamps();

            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'whatsapp_logs'
        );
    }
};