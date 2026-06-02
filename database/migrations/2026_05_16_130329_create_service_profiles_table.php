<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_profiles', function (
            Blueprint $table
        ) {

            $table->id();

            $table->string('name');

            $table->string('group_name');

            $table->decimal(
                'price',
                12,
                2
            )->default(0);

            $table->string('upload_rate');

            $table->string('download_rate');

            $table->string('rate_limit')
                  ->nullable();

            $table->string('burst_limit')
                  ->nullable();

            $table->string('burst_threshold')
                  ->nullable();

            $table->string('burst_time')
                  ->nullable();

            $table->string('min_rate')
                  ->nullable();

            $table->integer('priority')
                  ->default(8);

            $table->string('suspend_profile')
                  ->default('ISOLIR');

            $table->enum(
                'status',
                [
                    'ACTIVE',
                    'DISABLED'
                ]
            )->default('ACTIVE');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'service_profiles'
        );
    }
};