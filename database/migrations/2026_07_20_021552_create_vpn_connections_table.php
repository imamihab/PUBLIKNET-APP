<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'vpn_connections',
            function (Blueprint $table): void {
                $table->id();

                $table->foreignId('account_id')
                    ->constrained('accounts')
                    ->restrictOnDelete();

                $table->foreignId('nas_id')
                    ->constrained('nas')
                    ->cascadeOnDelete();

                $table->foreignId('vpn_server_id')
                    ->nullable()
                    ->constrained('vpn_servers')
                    ->restrictOnDelete();

                $table->string('connection_name');

                $table->string('username')
                    ->unique();

                $table->text('password');

                $table->enum('vpn_type', [
                    'L2TP',
                    'SSTP',
                ])->default('SSTP');

                $table->string('server_address')
                    ->nullable();

                $table->ipAddress('local_ip')
                    ->nullable();

                $table->ipAddress('remote_ip')
                    ->nullable()
                    ->unique();

                $table->string('profile_name')
                    ->nullable();

                $table->enum('provisioning_status', [
                    'DRAFT',
                    'PENDING',
                    'PROVISIONING',
                    'PROVISIONED',
                    'FAILED',
                ])->default('DRAFT');

                $table->enum('connection_status', [
                    'UNKNOWN',
                    'CONNECTED',
                    'DISCONNECTED',
                    'DISABLED',
                ])->default('UNKNOWN');

                $table->string('chr_reference')
                    ->nullable();

                $table->text('provision_error')
                    ->nullable();

                $table->timestamp('last_connected_at')
                    ->nullable();

                $table->timestamp('last_checked_at')
                    ->nullable();

                $table->timestamps();

                $table->unique(
                    [
                        'account_id',
                        'nas_id',
                    ],
                    'vpn_connections_account_nas_unique'
                );

                $table->index(
                    [
                        'account_id',
                        'connection_status',
                    ],
                    'vpn_connections_account_status_index'
                );

                $table->index(
                    [
                        'vpn_server_id',
                        'provisioning_status',
                    ],
                    'vpn_connections_server_provisioning_index'
                );
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('vpn_connections');
    }
};