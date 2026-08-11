<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = [
        'service_packages',
        'service_profiles',
        'nas',
        'billing_settings',
        'company_settings',
        'settings',
        'vpn_accounts',
        'whatsapp_templates',
        'whatsapp_logs',
        'activity_logs',
    ];

    public function up(): void
    {
        foreach ($this->tables as $tableName) {
            if (
                Schema::hasTable($tableName)
                && !Schema::hasColumn($tableName, 'account_id')
            ) {
                Schema::table(
                    $tableName,
                    function (Blueprint $table) {
                        $table->foreignId('account_id')
                            ->nullable()
                            ->constrained('accounts')
                            ->restrictOnDelete();
                    }
                );
            }
        }
    }

    public function down(): void
    {
        foreach (array_reverse($this->tables) as $tableName) {
            if (
                Schema::hasTable($tableName)
                && Schema::hasColumn($tableName, 'account_id')
            ) {
                Schema::table(
                    $tableName,
                    function (Blueprint $table) {
                        $table->dropConstrainedForeignId(
                            'account_id'
                        );
                    }
                );
            }
        }
    }
};