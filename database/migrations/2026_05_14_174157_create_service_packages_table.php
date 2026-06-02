<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_packages', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | General
            |--------------------------------------------------------------------------
            */

            $table->string('package_code')
                ->unique();

            $table->string('name');

            $table->text('description')
                ->nullable();

            $table->decimal('price', 12, 2)
                ->default(0);

            $table->decimal('tax', 12, 2)
                ->default(0);

            /*
            |--------------------------------------------------------------------------
            | MikroTik PPP Profile
            |--------------------------------------------------------------------------
            */

            $table->string('group_name')
                ->nullable();

            $table->string('mikrotik_profile')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Rate Limit
            |--------------------------------------------------------------------------
            */

            $table->integer('upload_rate')
                ->default(0);

            $table->integer('download_rate')
                ->default(0);

            /*
            |--------------------------------------------------------------------------
            | Burst Limit
            |--------------------------------------------------------------------------
            */

            $table->integer('burst_limit_upload')
                ->nullable();

            $table->integer('burst_limit_download')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Burst Threshold
            |--------------------------------------------------------------------------
            */

            $table->integer('burst_threshold_upload')
                ->nullable();

            $table->integer('burst_threshold_download')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Burst Time
            |--------------------------------------------------------------------------
            */

            $table->integer('burst_time_upload')
                ->nullable();

            $table->integer('burst_time_download')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Min Rate
            |--------------------------------------------------------------------------
            */

            $table->integer('min_rate_upload')
                ->nullable();

            $table->integer('min_rate_download')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Priority
            |--------------------------------------------------------------------------
            */

            $table->integer('priority')
                ->default(8);

            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */

            $table->enum('status', [
                'ACTIVE',
                'INACTIVE'
            ])->default('ACTIVE');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_packages');
    }
};