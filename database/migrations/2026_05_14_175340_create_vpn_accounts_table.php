<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vpn_accounts', function (Blueprint $table) {

            $table->id();

            $table->foreignId('nas_id')
                ->constrained('nas')
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | VPN Account
            |--------------------------------------------------------------------------
            */

            $table->string('username')
                ->unique();

            $table->string('password');

            /*
            |--------------------------------------------------------------------------
            | VPN
            |--------------------------------------------------------------------------
            */

            $table->enum('vpn_type', [
                'L2TP',
                'SSTP'
            ])->default('L2TP');

            $table->string('server_address')
                ->nullable();

            $table->ipAddress('tunnel_ip')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */

            $table->enum('status', [
                'ACTIVE',
                'DISABLED'
            ])->default('ACTIVE');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vpn_accounts');
    }
};