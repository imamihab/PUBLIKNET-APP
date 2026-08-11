<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (
            Blueprint $table
        ) {

            $table->id();

            $table->string(
                'ticket_number'
            )->unique();

            $table->foreignId(
                'customer_id'
            )->constrained();

            $table->foreignId(
                'service_id'
            )
            ->nullable()
            ->constrained(
                'customer_services'
            );

            $table->string(
                'subject'
            );

            $table->text(
                'description'
            );

            $table->enum(
                'category',
                [
                    'Internet Down',
                    'Slow Connection',
                    'Billing',
                    'Installation',
                    'Relocation',
                    'Other'
                ]
            )->default(
                'Other'
            );

            $table->enum(
                'priority',
                [
                    'LOW',
                    'MEDIUM',
                    'HIGH',
                    'CRITICAL'
                ]
            )->default(
                'MEDIUM'
            );

            $table->enum(
                'status',
                [
                    'OPEN',
                    'ASSIGNED',
                    'IN_PROGRESS',
                    'RESOLVED',
                    'CLOSED'
                ]
            )->default(
                'OPEN'
            );

            $table->unsignedBigInteger(
                'assigned_to'
            )->nullable();

            $table->timestamp(
                'closed_at'
            )->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'tickets'
        );
    }
};