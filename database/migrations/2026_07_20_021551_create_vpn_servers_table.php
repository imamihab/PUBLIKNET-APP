<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'vpn_servers',
            function (Blueprint $table): void {
                $table->id();

                $table->string('name');

                $table->string('code')
                    ->unique();

                $table->string('host')
                    ->nullable();

                $table->unsignedInteger('api_port')
                    ->default(8728);

                $table->boolean('api_ssl')
                    ->default(false);

                $table->string('api_username')
                    ->nullable();

                $table->text('api_password')
                    ->nullable();

                $table->enum('default_protocol', [
                    'L2TP',
                    'SSTP',
                ])->default('SSTP');

                $table->ipAddress('local_address')
                    ->nullable();

                $table->string('profile_name')
                    ->nullable();

                $table->string('sstp_domain')
                    ->nullable();

                $table->unsignedInteger('sstp_port')
                    ->default(443);

                $table->unsignedInteger('l2tp_port')
                    ->default(1701);

                $table->enum('status', [
                    'DRAFT',
                    'ACTIVE',
                    'DISABLED',
                ])->default('DRAFT');

                $table->timestamp('last_connected_at')
                    ->nullable();

                $table->timestamp('last_checked_at')
                    ->nullable();

                $table->text('last_error')
                    ->nullable();

                $table->timestamps();

                $table->index('status');
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('vpn_servers');
    }
};