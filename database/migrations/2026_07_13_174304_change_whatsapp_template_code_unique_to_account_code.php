<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table(
            'whatsapp_templates',
            function (Blueprint $table) {
                /*
                 * Hapus unique lama yang hanya memakai code.
                 */
                $table->dropUnique(
                    'whatsapp_templates_code_unique'
                );

                /*
                 * Buat unique baru per tenant.
                 */
                $table->unique(
                    [
                        'account_id',
                        'code',
                    ],
                    'whatsapp_templates_account_code_unique'
                );
            }
        );
    }

    public function down(): void
    {
        Schema::table(
            'whatsapp_templates',
            function (Blueprint $table) {
                $table->dropUnique(
                    'whatsapp_templates_account_code_unique'
                );

                $table->unique(
                    'code',
                    'whatsapp_templates_code_unique'
                );
            }
        );
    }
};