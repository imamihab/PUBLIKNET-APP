<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create(
            'company_settings',
            function (Blueprint $table) {

                $table->id();

                /*
                |--------------------------------------------------------------------------
                | COMPANY INFORMATION
                |--------------------------------------------------------------------------
                */

                $table->string(
                    'company_name'
                )->nullable();

                $table->text(
                    'company_address'
                )->nullable();

                $table->string(
                    'company_phone'
                )->nullable();

                $table->string(
                    'company_email'
                )->nullable();

                $table->string(
                    'company_website'
                )->nullable();

                /*
                |--------------------------------------------------------------------------
                | BRANDING
                |--------------------------------------------------------------------------
                */

                $table->string(
                    'company_logo'
                )->nullable();

                /*
                |--------------------------------------------------------------------------
                | PAYMENT INFORMATION
                |--------------------------------------------------------------------------
                */

                $table->text(
                    'payment_info'
                )->nullable();

                /*
                |--------------------------------------------------------------------------
                | INVOICE FOOTER
                |--------------------------------------------------------------------------
                */

                $table->text(
                    'invoice_footer'
                )->nullable();

                /*
                |--------------------------------------------------------------------------
                | TIMESTAMP
                |--------------------------------------------------------------------------
                */

                $table->timestamps();
            }
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(
            'company_settings'
        );
    }
};