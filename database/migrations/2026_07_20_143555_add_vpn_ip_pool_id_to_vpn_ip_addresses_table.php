<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vpn_ip_addresses', function (Blueprint $table) {
            $table->foreignId('vpn_ip_pool_id')
                ->nullable()
                ->after('vpn_server_id')
                ->constrained('vpn_ip_pools')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->index(
                [
                    'vpn_ip_pool_id',
                    'status',
                ],
                'vpn_ip_addresses_pool_status_index'
            );
        });
    }

    public function down(): void
    {
        Schema::table('vpn_ip_addresses', function (Blueprint $table) {
            $table->dropForeign([
                'vpn_ip_pool_id',
            ]);

            $table->dropIndex(
                'vpn_ip_addresses_pool_status_index'
            );

            $table->dropColumn(
                'vpn_ip_pool_id'
            );
        });
    }
};