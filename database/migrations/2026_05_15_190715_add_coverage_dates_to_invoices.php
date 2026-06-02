<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table(
            'invoices',
            function (Blueprint $table) {

                $table->date(
                    'coverage_start'
                )->nullable();

                $table->date(
                    'coverage_end'
                )->nullable();

            }
        );
    }

    public function down(): void
    {
        Schema::table(
            'invoices',
            function (Blueprint $table) {

                $table->dropColumn([
                    'coverage_start',
                    'coverage_end'
                ]);

            }
        );
    }
};