<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel master account/tenant.
     */
    public function up(): void
    {
        Schema::create('accounts', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Identitas tenant
            |--------------------------------------------------------------------------
            */

            $table->string('name');

            $table->string('code')
                ->unique();

            /*
            |--------------------------------------------------------------------------
            | Status tenant
            |--------------------------------------------------------------------------
            |
            | ACTIVE    : tenant dapat menggunakan aplikasi
            | SUSPENDED : tenant sementara dinonaktifkan
            | INACTIVE  : tenant tidak aktif
            |
            */

            $table->string('status')
                ->default('ACTIVE');

            /*
            |--------------------------------------------------------------------------
            | Informasi tambahan
            |--------------------------------------------------------------------------
            */

            $table->string('email')
                ->nullable();

            $table->string('phone')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel accounts saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};