<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table(
            'customer_services',
            function (Blueprint $table) {

                $table->string('member_status')
                    ->default('ACTIVE')
                    ->after('status');

            }
        );
    }

    public function down(): void
    {
        Schema::table(
            'customer_services',
            function (Blueprint $table) {

                $table->dropColumn(
                    'member_status'
                );

            }
        );
    }
};