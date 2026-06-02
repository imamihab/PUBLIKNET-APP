<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_services', function (Blueprint $table) {

            $table->enum('nas_mode', [
                'SPECIFIC',
                'ALL'
            ])->default('SPECIFIC')
              ->after('nas_id');

        });
    }

    public function down(): void
    {
        Schema::table('customer_services', function (Blueprint $table) {

            $table->dropColumn('nas_mode');

        });
    }
};