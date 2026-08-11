<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vpn_ip_pools', function (Blueprint $table) {
            $table->id();

            $table->foreignId('vpn_server_id')
                ->constrained('vpn_servers')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('name', 150);

            /*
            |--------------------------------------------------------------------------
            | Network configuration
            |--------------------------------------------------------------------------
            |
            | Contoh:
            | network_cidr     = 192.168.0.0/24
            | local_ip         = 192.168.0.1
            | allocation_start = 192.168.0.2
            | allocation_end   = 192.168.0.254
            |
            */

            $table->string('network_cidr', 50);
            $table->string('local_ip', 45);
            $table->string('allocation_start', 45)->nullable();
            $table->string('allocation_end', 45)->nullable();

            $table->string('dns_primary', 45)->nullable();
            $table->string('dns_secondary', 45)->nullable();

            $table->string('status', 20)
                ->default('ACTIVE');

            $table->unsignedInteger('total_addresses')
                ->default(0);

            $table->unsignedInteger('available_addresses')
                ->default(0);

            $table->unsignedInteger('assigned_addresses')
                ->default(0);

            $table->text('description')->nullable();

            $table->timestamps();

            $table->unique(
                [
                    'vpn_server_id',
                    'network_cidr',
                ],
                'vpn_ip_pools_server_cidr_unique'
            );

            $table->index(
                [
                    'vpn_server_id',
                    'status',
                ],
                'vpn_ip_pools_server_status_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vpn_ip_pools');
    }
};