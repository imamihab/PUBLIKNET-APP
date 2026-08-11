<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->text('address')
                ->nullable()
                ->after('phone');

            $table->string('city', 100)
                ->nullable()
                ->after('address');

            $table->string('province', 100)
                ->nullable()
                ->after('city');

            $table->string('postal_code', 10)
                ->nullable()
                ->after('province');
        });
    }

    public function down(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->dropColumn([
                'address',
                'city',
                'province',
                'postal_code',
            ]);
        });
    }
};