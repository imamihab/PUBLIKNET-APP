<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_services', function (Blueprint $table) {
            $table->dropUnique(
                'customer_services_username_unique'
            );

            $table->unique(
                [
                    'account_id',
                    'username',
                ],
                'customer_services_account_username_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('customer_services', function (Blueprint $table) {
            $table->dropUnique(
                'customer_services_account_username_unique'
            );

            $table->unique(
                'username',
                'customer_services_username_unique'
            );
        });
    }
};