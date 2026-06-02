<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nas', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | General
            |--------------------------------------------------------------------------
            */

            $table->string('name');

            $table->string('short_name')
                ->nullable();

            $table->string('location')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | NAS Connection
            |--------------------------------------------------------------------------
            */

            $table->ipAddress('ip_address');

            $table->ipAddress('vpn_ip')
                ->nullable();

            $table->string('radius_secret');

            /*
            |--------------------------------------------------------------------------
            | SNMP
            |--------------------------------------------------------------------------
            */

            $table->string('snmp_community')
                ->nullable();

            $table->integer('snmp_port')
                ->default(161);

            /*
            |--------------------------------------------------------------------------
            | Router Identity
            |--------------------------------------------------------------------------
            */

            $table->string('router_model')
                ->nullable();

            $table->string('router_os_version')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */

            $table->enum('status', [
                'ONLINE',
                'OFFLINE',
                'DISABLED'
            ])->default('OFFLINE');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nas');
    }
};