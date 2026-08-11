<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'vpn_ip_addresses',
            function (Blueprint $table): void {
                $table->id();

                $table->foreignId('vpn_server_id')
                    ->constrained('vpn_servers')
                    ->cascadeOnDelete();

                $table->ipAddress('ip_address');

                $table->enum('status', [
                    'AVAILABLE',
                    'RESERVED',
                    'ASSIGNED',
                    'DISABLED',
                ])->default('AVAILABLE');

                $table->foreignId('vpn_connection_id')
                    ->nullable()
                    ->constrained('vpn_connections')
                    ->nullOnDelete();

                $table->timestamp('reserved_at')
                    ->nullable();

                $table->timestamp('assigned_at')
                    ->nullable();

                $table->timestamp('released_at')
                    ->nullable();

                $table->timestamps();

                $table->unique(
                    [
                        'vpn_server_id',
                        'ip_address',
                    ],
                    'vpn_ip_server_address_unique'
                );

                $table->index(
                    [
                        'vpn_server_id',
                        'status',
                    ],
                    'vpn_ip_server_status_index'
                );
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('vpn_ip_addresses');
    }
};