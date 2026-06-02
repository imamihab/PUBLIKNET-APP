<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_services', function (Blueprint $table) {

            $table->foreignId('nas_id')
                ->nullable()
                ->after('customer_id')
                ->constrained('nas')
                ->nullOnDelete();

        });
    }

    public function down(): void
    {
        Schema::table('customer_services', function (Blueprint $table) {

            $table->dropForeign([
                'nas_id'
            ]);

            $table->dropColumn('nas_id');

        });
    }
};