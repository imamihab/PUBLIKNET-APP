<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_services', function (Blueprint $table) {

            $table->foreignId('service_package_id')
                ->nullable()
                ->after('password')
                ->constrained('service_packages')
                ->nullOnDelete();

        });
    }

    public function down(): void
    {
        Schema::table('customer_services', function (Blueprint $table) {

            $table->dropForeign([
                'service_package_id'
            ]);

            $table->dropColumn('service_package_id');

        });
    }
};